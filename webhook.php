<?php

$BOT_TOKEN = getenv('TELEGRAM_BOT_TOKEN') ?: "YOUR_BOT_TOKEN_HERE";
$CHAT_ID   = getenv('TELEGRAM_CHAT_ID')   ?: "YOUR_CHAT_ID_HERE";

function send_telegram($text) {
    global $BOT_TOKEN, $CHAT_ID;
    $url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
    $payload = [
        "chat_id"    => $CHAT_ID,
        "text"       => $text,
        "parse_mode" => "HTML"
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

// Get incoming JSON
$input = file_get_contents("php://input");
$data  = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "no data"]);
    exit;
}

$event  = $data["event"]  ?? "";
$side   = strtoupper($data["side"]   ?? "");
$symbol = $data["symbol"] ?? "";
$tf     = $data["tf"]     ?? "";
$entry  = $data["entry"]  ?? "";
$sl     = $data["sl"]     ?? "";
$tp1    = $data["tp1"]    ?? "";
$tp2    = $data["tp2"]    ?? "";
$tp3    = $data["tp3"]    ?? "";

if ($event === "ENTRY") {
    $emoji = ($side === "BUY") ? "🟢" : "🔴";
    $msg = "🚀 <b>TradingGain Sniper Signal</b>\n\n"
         . "{$emoji} <b>Side:</b> {$side}\n"
         . "📌 <b>Symbol:</b> {$symbol}\n"
         . "⏱ <b>Timeframe:</b> {$tf}\n\n"
         . "🎯 <b>Entry:</b> {$entry}\n"
         . "🛑 <b>Stop Loss:</b> {$sl}\n"
         . "✅ <b>TP1:</b> {$tp1}\n"
         . "✅ <b>TP2:</b> {$tp2}\n"
         . "✅ <b>TP3:</b> {$tp3}\n";
    send_telegram($msg);

} elseif ($event === "TP1") {
    send_telegram("✅ <b>TP1 Hit!</b> — {$symbol} {$side}");

} elseif ($event === "TP2") {
    send_telegram("✅✅ <b>TP2 Hit!</b> — {$symbol} {$side}");

} elseif ($event === "TP3") {
    send_telegram("🏆 <b>TP3 Hit!</b> — {$symbol} {$side}");

} elseif ($event === "SL") {
    send_telegram("🛑 <b>Stop Loss Hit</b> — {$symbol} {$side}");

} elseif ($event === "CLOSE") {
    send_telegram("🔒 <b>Position Closed</b> — {$symbol} {$side}");
}

http_response_code(200);
echo json_encode(["status" => "ok"]);
?>
