import telebot
import random
from telebot import types

bot = telebot.TeleBot("8592964552:AAGOK0TmB7BDcUcujwb7CKP2Ll2pLHq7Bmo")

choices = ["Камень", "Ножницы", "Бумага"]

@bot.message_handler(commands=['start'])
def start(message):
    keyboard = types.ReplyKeyboardMarkup(resize_keyboard=True)
    keyboard.add(types.KeyboardButton("Камень"), types.KeyboardButton("Ножницы"), types.KeyboardButton("Бумага"))

    bot.send_message(message.chat.id, "Игра камень-ножницы-бумага, выбери свой вариант.", reply_markup=keyboard)

@bot.message_handler(func=lambda message: message.text in choices)
def play(message):
    user_choice = message.text
    bot_choice = random.choice(choices)

    result = winner(user_choice, bot_choice)
    bot.send_message(message.chat.id, f"Вы выбрали {user_choice}\nБот выбрал {bot_choice}\n{result}")

def winner(user, bot):
    if user == bot:
        return "Ничья"
    if ((user == "Бумага" and bot == "Камень") or (user == "Камень" and bot == "Ножницы") or (user == "Ножницы" and bot == "Бумага")):
        return "Вы победили"
    else:
        return "Бот победил"


bot.infinity_polling()