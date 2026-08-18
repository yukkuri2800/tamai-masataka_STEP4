<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $age = $_POST['age'];
        $telephone = $_POST['telephone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $question = $_POST['question'];
        $gender = $_POST['gender'];
    }

    if (preg_match('/[^ぁ-んァ-ヶー一-龠a-zA-Z\s]/u', $username)) {
        echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます</p>";
        exit();
    }
    if (!preg_match('/^[0-150]+$/', $age)) {
        echo "<p>年齢は0から150の間で入力してください</p>";
        exit();
    }
    if (!preg_match('/^[0-9-]+$/', $phone)) {
        echo "<p>電話番号は半角数字とハイフンのみ使用できます</p>";
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p>メールアドレスの形式が正しくありません</p>";
        exit();
    }
    if (!preg_match('/^[^ぁ-んァ-ヶー一-龠a-zA-Z0-9-\s]/u', $address)) {
        echo "<p>住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます</p>";
        exit();
    }

</body>
</html>