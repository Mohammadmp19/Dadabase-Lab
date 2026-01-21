<?php
    $post_id = 1;

    $conn = mysqli_connect("localhost", "root", "", "comments");

    if (isset($_POST["post_comment"]))
    {
        $name = mysqli_real_escape_string($conn, $_POST["name"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $comment = mysqli_real_escape_string($conn, $_POST["comment"]);
        $post_id = mysqli_real_escape_string($conn, $_POST["post_id"]);
        $reply_of = 0;

        mysqli_query($conn, "INSERT INTO comments(name, email, comment, post_id, created_at, reply_of) VALUES ('" . $name . "', '" . $email . "', '" . $comment . "', '" . $post_id . "', NOW(), '" . $reply_of . "')");
        echo "<p>Comment has been posted.</p>";
    }

    if (isset($_POST["do_reply"]))
    {
        $name = mysqli_real_escape_string($conn, $_POST["name"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $comment = mysqli_real_escape_string($conn, $_POST["comment"]);
        $post_id = mysqli_real_escape_string($conn, $_POST["post_id"]);
        $reply_of = mysqli_real_escape_string($conn, $_POST["reply_of"]);

        $result = mysqli_query($conn, "SELECT * FROM comments WHERE id = " . $reply_of);
        if (mysqli_num_rows($result) > 0)
        {
            $row = mysqli_fetch_object($result);

            $headers = 'From: YourWebsite <no-reply@yourwebsite.com>' . "\r\n";
            $headers .= 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            
            $subject = "Reply on your comment";

            $body = "<h1>Reply from:</h1>";
            $body .= "<p>Name: " . $name . "</p>";
            $body .= "<p>Email: " . $email . "</p>";
            $body .= "<p>Reply: " . $comment . "</p>";

            // mail($row->email, $subject, $body, $headers);
        }

        mysqli_query($conn, "INSERT INTO comments(name, email, comment, post_id, created_at, reply_of) VALUES ('" . $name . "', '" . $email . "', '" . $comment . "', '" . $post_id . "', NOW(), '" . $reply_of . "')");
        echo "<p>Reply has been posted.</p>";
    }

    $result = mysqli_query($conn, "SELECT * FROM comments WHERE post_id = " . $post_id);

    $comments = array();
    while ($row = mysqli_fetch_object($result))
    {
        array_push($comments, $row);
    }

    // Optimization: Use a hash map to group replies by parent ID.
    // This reduces the complexity from O(N^2) (nested loop) to O(N).
    // Original implementation iterated all comments for every root comment.

    $replies_by_parent = array();
    $root_comments = array();

    // Pass 1: Group all comments (O(N))
    foreach ($comments as $comment) {
        // Initialize replies array for every comment to avoid undefined property warnings
        // if we decide to treat replies as parents later, or just for consistency.
        $comment->replies = array();

        if ($comment->reply_of == 0) {
            $root_comments[] = $comment;
        } else {
            if (!isset($replies_by_parent[$comment->reply_of])) {
                $replies_by_parent[$comment->reply_of] = array();
            }
            $replies_by_parent[$comment->reply_of][] = $comment;
        }
    }

    // Pass 2: Assign replies to their parents (O(N_roots))
    foreach ($root_comments as $comment) {
        if (isset($replies_by_parent[$comment->id])) {
            $comment->replies = $replies_by_parent[$comment->id];
        }
    }

    // Replace the main comments array with just root comments for the view loop
    // This matches the logic of the original code which relied on 'reply_of == 0' check
    // inside the loop or assumed the view only iterates roots (though the original code
    // iterated ALL comments and added empty replies to children, but the HTML output
    // logic likely expects roots at the top level).
    //
    // WAIT: The original view loop iterates `foreach ($comments as $comment)`.
    // In the original code, it iterated over the original array.
    // But it did `unset($comments[$reply_key])` inside the loop.
    // So children were removed from the main `$comments` array as they were found.
    // Thus, the final iteration effectively only showed roots (or orphans that weren't found).

    $comments = $root_comments;
?>

<form action="index.php" method="post">

    <input type="hidden" name="post_id" value="<?php echo $post_id; ?>" required>

    <p>
        <label>Your name</label>
        <input type="text" name="name" required>
    </p>

    <p>
        <label>Your email address</label>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Comment</label>
        <textarea name="comment" required></textarea>
    </p>

    <p>
        <input type="submit" value="Add Comment" name="post_comment">
    </p>
</form>

<ul class="comments">
    <?php foreach ($comments as $comment): ?>
        <li>
            <p>
                <?php echo $comment->name; ?>
            </p>

            <p>
                <?php echo $comment->comment; ?>
            </p>

            <p>
                <?php echo date("F d, Y h:i a", strtotime($comment->created_at)); ?>
            </p>

            <ul class="comments reply">
                <?php foreach ($comment->replies as $reply): ?>
                    <li>
                        <p>
                            <?php echo $reply->name; ?>
                        </p>

                        <p>
                            <?php echo $reply->comment; ?>
                        </p>

                        <p>
                            <?php echo date("F d, Y h:i a", strtotime($reply->created_at)); ?>
                        </p>

                        <div onclick="showReplyForReplyForm(this);" data-name="<?php echo $reply->name; ?>" data-id="<?php echo $comment->id; ?>"> Reply</div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div data-id="<?php echo $comment->id; ?>" onclick="showReplyForm(this);">Reply</div>

            <form action="index.php" method="post" id="form-<?php echo $comment->id; ?>" style="display: none;">
                
                <input type="hidden" name="reply_of" value="<?php echo $comment->id; ?>" required>
                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>" required>

                <p>
                    <label>Your name</label>
                    <input type="text" name="name" required>
                </p>

                <p>
                    <label>Your email address</label>
                    <input type="email" name="email" required>
                </p>

                <p>
                    <label>Comment</label>
                    <textarea name="comment" required></textarea>
                </p>

                <p>
                    <input type="submit" value="Reply" name="do_reply">
                </p>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<script>

function showReplyForm(self) {
    var commentId = self.getAttribute("data-id");
    if (document.getElementById("form-" + commentId).style.display == "") {
        document.getElementById("form-" + commentId).style.display = "none";
    } else {
        document.getElementById("form-" + commentId).style.display = "";
    }
}

function showReplyForReplyForm(self) {
    var commentId = self.getAttribute("data-id");
    var name = self.getAttribute("data-name");

    if (document.getElementById("form-" + commentId).style.display == "") {
        document.getElementById("form-" + commentId).style.display = "none";
    } else {
        document.getElementById("form-" + commentId).style.display = "";
    }

    document.querySelector("#form-" + commentId + " textarea[name=comment]").value = "@" + name;
    document.getElementById("form-" + commentId).scrollIntoView();
}

</script>