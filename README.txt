DoniaPay V2 Telegram Bot Setup Instructions:

1. Edit bot.php and webhook.php:
   - Replace YOUR_BOT_TOKEN with your Telegram Bot Token from @BotFather.
   - Replace YOUR_API_KEY with your DoniaPay API Key.
   - Replace 'https://yourdomain.com/webhook.php' in bot.php with your actual webhook file URL.

2. Upload files to your SSL-enabled server.

3. Set Webhook for your Bot by visiting this URL in your browser:
   https://api.telegram.org/botYOUR_BOT_TOKEN/setWebhook?url=https://yourdomain.com/bot.php

4. In your DoniaPay Dashboard, ensure your Webhook URL is set to:
   https://yourdomain.com/webhook.php

5. Use /pay in the bot to test.
