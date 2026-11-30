# راهنمای نصب زمرد ملل روی Pars Web Server / cPanel

> **وضعیت تولید — ۳۰ نوامبر ۲۰۲۶: توقف انتشار جایگزین**
>
> این مخزن یک برنامهٔ Django مستقل است و نسخهٔ در حال سرویس‌دهی سایت نیست. بررسی زنده نشان داد دامنه از برنامهٔ قدیمی‌تر Saeit سرویس می‌گیرد. این بسته فقط ۷ مسیر مشترک با مخزن Saeit دارد و جایگزینی مستقیم آن می‌تواند قابلیت‌ها یا داده‌های فعلی را از دسترس خارج کند.
>
> مسیر قدیمی `/home/zomorodm/zomorodmelal-app` تأیید نشده و نباید استفاده شود. این برنامه را روی ریشهٔ برنامهٔ فعلی یا `public_html` نصب نکنید. ابتدا باید یک Passenger application مستقل، پایگاه دادهٔ مستقل و مسیر آزمایشی جداگانه ایجاد و تأیید شود. هیچ تعویض دامنه یا مهاجرت پایگاه داده‌ای در این مرحله مجاز نیست.
>
> Workflow انتشار اکنون عمداً فقط با اجرای دستی، ورودی `confirm_cutover=ENABLE` و متغیر مخزن `ZOMOROD_CODEX_PRODUCTION_READY=true` قابل اجراست؛ علاوه بر آن، نگاشت Passenger باید به ریشهٔ اختصاصی این برنامه اشاره کند. تا پیش از تکمیل این پیش‌نیازها، متغیر را فعال نکنید.


این نسخه برای اجرای Django با Passenger آماده شده است.

## قرارداد اجرای تولید و cPanel

- دامنه: `https://zomorodmelal.ir`
- Application Root: پس از ایجاد Passenger application مستقل، مسیر اختصاصی زیر Home؛ هنوز provision نشده است.
- Python App root must expose `manage.py` and `passenger_wsgi.py` directly
- Startup File: `passenger_wsgi.py`
- Entry Point: `application`
- Python: 3.11.x
- تنظیم Django: `DJANGO_SETTINGS_MODULE=config.settings`

ریشه Application Root باید مستقیماً شامل این موارد باشد:

```text
manage.py
passenger_wsgi.py
config/
apps/
templates/
static/
requirements.txt
requirements-host.txt
```

## متغیرهای محیطی cPanel

در Python App/Passenger محیط تولید این مقادیر را تنظیم کنید:

```text
DJANGO_SETTINGS_MODULE=config.settings
DJANGO_DEBUG=False
DJANGO_ALLOWED_HOSTS=zomorodmelal.ir,www.zomorodmelal.ir
DJANGO_CSRF_TRUSTED_ORIGINS=https://zomorodmelal.ir,https://www.zomorodmelal.ir
DJANGO_SECRET_KEY=<یک مقدار محرمانه و طولانی>
```

در صورت استفاده از PostgreSQL:

```text
DATABASE_URL=postgresql://USER:PASSWORD@HOST:5432/DBNAME
```

کلیدهای سرویس‌های AI فقط در Environment Variables هاست قرار گیرند و داخل Git commit نشوند.

## نصب دستی و بررسی Passenger

از Terminal/SSH هاست:

```bash
cd "$HOME/zomorodmelal-app"
python3.11 -m venv .venv
source .venv/bin/activate
python -m pip install --upgrade pip
python -m pip install -r requirements-host.txt

python manage.py check
python manage.py check --deploy
python manage.py migrate
python manage.py collectstatic --noinput
python -c "import config.wsgi; import passenger_wsgi; print('WSGI OK')"
touch tmp/restart.txt
```

اگر `tmp` وجود ندارد:

```bash
mkdir -p tmp
touch tmp/restart.txt
```

## تنظیم Passenger در cPanel

در بخش Setup Python App:

- Python version = 3.11.x
- Application root = `zomorodmelal-app` فقط پس از provision مستقل و بررسی مسیر
- Application URL = مسیر جداگانهٔ تأییدشده؛ دامنهٔ اصلی فعلاً به برنامهٔ فعلی متصل است و نباید اینجا جایگزین شود.
- Startup file = `passenger_wsgi.py`
- Entry point = `application`

پس از هر تغییر کد، Restart فقط همان برنامهٔ مستقل را انجام دهید. Restart برنامهٔ فعلی سایت در این مرحله ممنوع است.

## تست نهایی

```bash
curl -I https://zomorodmelal.ir/
```

خروجی نباید Directory Listing یا صفحه خام LiteSpeed باشد؛ باید پاسخ برنامه Django باشد.

همچنین:

```bash
python manage.py check --deploy
python -c "import passenger_wsgi; print(passenger_wsgi.application)"
```

## نکته مهم

پروژه نباید برای حل مشکل Passenger داخل `public_html` کپی شود. اگر دامنه Directory Listing نشان می‌دهد، ابتدا VirtualHost/Domain mapping، Application Root و Passenger را اصلاح کنید.
