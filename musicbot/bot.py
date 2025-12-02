import logging
from telegram import Update, WebAppInfo, InlineKeyboardButton, InlineKeyboardMarkup
from telegram.ext import Application, CommandHandler, ContextTypes

# 🔥 URL вашего хостинга (замените на ваш домен)
# Пример: https://ваш-сайт.ru или https://ваш-логин.pythonanywhere.com
HOSTING_URL = "https://telegram-tictactoe-demo.glitch.me"  # ← ЗАМЕНИТЕ НА ВАШ!

TOKEN = "8107156360:AAGdJJX_Y8YYndw-S-ve-FQg_w9eVh7Fn1w"
logging.basicConfig(level=logging.INFO)

async def start(update: Update, context: ContextTypes.DEFAULT_TYPE):
    keyboard = [
        [InlineKeyboardButton(
            "🎮 Играть в крестики-нолики",
            web_app=WebAppInfo(url=f"{HOSTING_URL}/game.php")
        )],
        [InlineKeyboardButton(
            "🎵 Открыть музыкальный плеер", 
            web_app=WebAppInfo(url=f"{HOSTING_URL}/music.php")
        )]
    ]
    
    reply_markup = InlineKeyboardMarkup(keyboard)
    
    await update.message.reply_text(
        "🎉 **MusicBot на хостинге!** 🚀\n\n"
        "Нажмите кнопку чтобы открыть:",
        reply_markup=reply_markup,
        parse_mode='Markdown'
    )

def main():
    app = Application.builder().token(TOKEN).build()
    app.add_handler(CommandHandler("start", start))
    
    print("=" * 60)
    print("🤖 БОТ ЗАПУЩЕН ДЛЯ ХОСТИНГА!")
    print(f"🌐 Хостинг: {HOSTING_URL}")
    print(f"🎮 Игра: {HOSTING_URL}/game.php")
    print(f"🎵 Музыка: {HOSTING_URL}/music.php")
    print("=" * 60)
    print("\n📱 В Telegram: /start")
    
    app.run_polling()

if __name__ == "__main__":
    main()
