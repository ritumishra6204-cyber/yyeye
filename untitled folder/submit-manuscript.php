<?php
$conn = mysqli_connect(
"localhost",
"root",
"",
"ijpr"
);

if(isset($_POST['submit']))
{
    $author = $_POST['author'];
    $email = $_POST['email'];
    $title = $_POST['title'];
    $type = $_POST['type'];
    $abstract = $_POST['abstract'];

    $file = $_FILES['manuscript'];

    $filename = time().'_'.$file['name'];

    move_uploaded_file(
        $file['tmp_name'],
        'uploads/'.$filename
    );

    mysqli_query(
        $conn,
        "INSERT INTO manuscripts
        (author_name,email,article_title,article_type,abstract,manuscript_file)
        VALUES
        ('$author','$email','$title','$type','$abstract','$filename')"
    );

    echo "Manuscript Submitted Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Manuscript</title>
</head>
<body>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="author" placeholder="Author Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="title" placeholder="Article Title" required>

<select name="type">
    <option>Research Article</option>
    <option>Review Article</option>
    <option>Case Report</option>
</select>

<textarea name="abstract" rows="5"></textarea>

<input type="file" name="manuscript" required>

<button type="submit" name="submit">
Submit Manuscript
</button>

</form>

</body>
</html>