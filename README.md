# TradingView → Telegram Sniper Bot

A minimal PHP webhook that bridges TradingView alerts to a Telegram chat with clean, formatted trade signal messages.

## Features
- Receives JSON webhooks from TradingView Pine Script alerts
- Sends formatted Telegram messages for: Entry, TP1, TP2, TP3, Stop Loss, Close
- Supports BUY/SELL with color-coded emojis
- Zero dependencies — pure PHP + cURL

## Setup

1. Upload `webhook.php` to any PHP-enabled server
2. Set your `BOT_TOKEN` and `CHAT_ID` in the file
3. In TradingView alert → **Webhook URL**: `https://yourdomain.com/webhook.php`

## Alert Message Format (JSON)
```json
{
  "event":  "ENTRY",
  "side":   "BUY",
  "symbol": "BTCUSDT",
  "tf":     "1H",
  "entry":  "105000",
  "sl":     "104000",
  "tp1":    "106000",
  "tp2":    "107500",
  "tp3":    "109000"
}
```

### Event Types
| Event   | Description          |
|---------|----------------------|
| `ENTRY` | New trade signal     |
| `TP1`   | Take Profit 1 hit    |
| `TP2`   | Take Profit 2 hit    |
| `TP3`   | Take Profit 3 hit    |
| `SL`    | Stop Loss hit        |
| `CLOSE` | Position closed      |

## Security Note
Move credentials to environment variables before making the repo public.
