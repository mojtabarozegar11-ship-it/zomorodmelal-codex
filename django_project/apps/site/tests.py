from django.test import SimpleTestCase
from django.urls import resolve


class SiteContractTests(SimpleTestCase):
    def test_routes(self):
        self.assertEqual(resolve("/").url_name, "home")
        self.assertEqual(resolve("/health/").url_name, "website-health")
        self.assertEqual(resolve("/encyclopedia/").url_name, "encyclopedia")
        self.assertEqual(resolve("/games/").url_name, "games")
        self.assertEqual(resolve("/page/example/").url_name, "page-detail")

    def test_homepage_renders_science_led_company_positioning(self):
        response = self.client.get("/")
        self.assertEqual(response.status_code, 200)
        self.assertContains(response, "زمرد ملل؛ هوش زنده زمین")
        self.assertContains(response, "حوزه‌های راهبردی فعالیت")
        self.assertContains(response, "چشم‌انداز علمی و فناوری")
        self.assertContains(response, "زنجیره یکپارچه ارزش")
        self.assertContains(response, "ادعای وجود آزمایشگاه")
        self.assertContains(response, 'href="/services/"')
