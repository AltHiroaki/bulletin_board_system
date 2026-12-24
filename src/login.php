<?php
session_start();

$mysqli = new mysqli('localhost', 'intern', 'password', 'test');

if($mysqli->connect_error){
    echo $mysqli->connect_error;
    exit();
}else{
    $mysqli->set_charset('utf8');
}

if(isset($_SESSION['user_id'])) {
    header('Location: /table');
    exit();
}

/**
 * 課題２：
 * POSTで受け取った username / password を使って、
 * trx_users に一致するユーザーがいるか確認してください。
 *
 * 一致するユーザーがいれば、
 * $_SESSION['user_id'] にユーザーIDを、
 * $_SESSION['user_name'] にユーザー名を格納してください。
 */


// ログインフォームが送信されたときだけ照合する
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM trx_users WHERE user_name = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        // 以前の登録方法（ソルトなしの SHA-256）で保存されたパスワードか
        $is_legacy = hash_equals($row['password'], hash("sha256", $password));

        if (!$is_legacy && !password_verify($password, $row['password'])) {
            continue;
        }

        if ($is_legacy) {
            // 安全な形式に置き換える
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $mysqli->prepare("UPDATE trx_users SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hash, $row['id']);
            $update->execute();
        }

        // ログイン前のセッションIDを使い続けない（セッション固定攻撃の対策）
        session_regenerate_id(true);
        $_SESSION['user_id'] = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
        $_SESSION['user_name'] = htmlspecialchars($row['user_name'], ENT_QUOTES, 'UTF-8');
        header('Location: /table');
        exit();
    }
}

$mysqli->close();

?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
	</head>
	<body>
		<h2>ログイン</h2>
		<form action="/login" method="post">
		  ユーザ: <input type="text" name="username" /><br/>
		  パスワード: <input type="password" name="password" /><br/>
		  <input type="submit" />
		</form>
        <br>
        <form action="/newUser" method="post">
            <input type="submit" value="新規登録" />
        </form>
	</body>
</html>