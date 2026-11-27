import getpass
import re
import requests

BASE_URL = "http://127.0.0.1:8000"


def show_tariffs(max_price=None):
    params = {}
    if max_price is not None:
        params["max_price"] = max_price

    resp = requests.get(f"{BASE_URL}/api/tariffs", params=params, timeout=5)
    resp.raise_for_status()
    data = resp.json()

    print(f"\nЗнайдено тарифів: {data['count']}")
    print("-" * 65)
    for t in data["items"]:
        cat = t["category"]["name"] if t["category"] else "Без категорії"
        tv = "ТБ: Так" if t["hasTv"] else "ТБ: Ні"
        print(f"[{t['id']}] {t['name']} ({cat}) — {t['speedMbps']} Мбіт/с | {t['price']} грн/міс | {tv}")
    print("-" * 65)


def show_tariff_detail():
    tariff_id = input("Введіть ID тарифу: ").strip()
    resp = requests.get(f"{BASE_URL}/api/tariffs/{tariff_id}", timeout=5)

    if resp.status_code == 404:
        print("Тариф із таким ID не знайдено.")
        return

    resp.raise_for_status()
    t = resp.json()
    cat = t["category"]["name"] if t["category"] else "—"

    print("\n" + "=" * 60)
    print(f"Назва:      {t['name']}")
    print(f"Категорія:  {cat}")
    print(f"Швидкість:  {t['speedMbps']} Мбіт/с")
    print(f"Ціна:       {t['price']} грн/міс")
    print(f"ТБ:         {'Включено' if t['hasTv'] else 'Немає'}")
    print(f"Опис:       {t['description'] or 'Немає опису'}")
    print("=" * 60)


def login_to_admin():
    print("\n--- Вхід в адмінку через сесію ---")
    email = input("Email: ").strip()
    password = getpass.getpass("Пароль: ")

    session = requests.Session()
    login_page = session.get(f"{BASE_URL}/login", timeout=5)
    login_page.raise_for_status()

    match = re.search(r'name="_csrf_token"\s+value="([^"]+)"', login_page.text)
    csrf_token = match.group(1) if match else ""

    payload = {
        "_username": email,
        "_password": password,
        "_csrf_token": csrf_token,
    }

    session.post(f"{BASE_URL}/login", data=payload, allow_redirects=True, timeout=5)
    admin_resp = session.get(f"{BASE_URL}/admin", allow_redirects=True, timeout=5)

    if "/login" in admin_resp.url or admin_resp.status_code != 200:
        print("Помилка входу: невірний логін/пароль або немає прав ROLE_ADMIN.")
    else:
        print(f"Успішний вхід! Доступ до адмінки отримано: {admin_resp.url} (HTTP {admin_resp.status_code})")


def main():
    while True:
        print("\n=== NetProvider Python Client ===")
        print("1. Усі тарифи (JSON API)")
        print("2. Тарифи до певної ціни (max_price)")
        print("3. Деталі тарифу за ID")
        print("4. Перевірити вхід в адмінку (сесія)")
        print("0. Вихід")

        choice = input("Оберіть дію: ").strip()
        try:
            if choice == "1":
                show_tariffs()
            elif choice == "2":
                price = input("Максимальна ціна (грн/міс): ").strip()
                show_tariffs(max_price=price)
            elif choice == "3":
                show_tariff_detail()
            elif choice == "4":
                login_to_admin()
            elif choice == "0":
                break
            else:
                print("Невідома команда.")
        except requests.RequestException as e:
            print(f"Помилка з'єднання із сервером: {e}")


if __name__ == "__main__":
    main()