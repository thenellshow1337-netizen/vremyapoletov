<?php
token = "8762229514:AAH-u6lvUJGfY1SxA_qImdktDLee0helJAg";
$chat_id = "6238341223";

header('Content-Type: application/json');

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!$input) {
    echo json_encode(['ok' => false, 'error' => 'Данные не получены']);
    exit;
}

$name = htmlspecialchars($input['username']);
$city = htmlspecialchars($input['city']);
$format = htmlspecialchars($input['format']);
$message = htmlspecialchars($input['message']);

$text = "📩 <b>Новое письмо на передовую</b>\n\n";
$text .= "👤 <b>Имя:</b> $name\n";
$text .= "📍 <b>Город:</b> $city\n";
$text .= "📂 <b>Формат:</b> $format\n";
$text .= "📝 <b>Сообщение:</b>\n<i>$message</i>";

$url = "https://api.telegram.org/bot$token/sendMessage";

$postFields = [
    'chat_id' => $chat_id,
    'text' => $text,
    'parse_mode' => 'HTML'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo $result;
} else {
    echo json_encode(['ok' => false, 'error' => 'Ошибка сервера Telegram (код '.$httpCode.')']);
}
?>
