from playwright.sync_api import sync_playwright
import os
import time

def run_cuj(page):
    # 1. Home
    page.goto("http://localhost:8000")
    page.wait_for_timeout(2000) # Give it more time
    page.screenshot(path="verification/screenshots/home.png")

    # 2. Tienda
    # The text is "TIENDA" in the menu
    page.click("text=TIENDA")
    page.wait_for_timeout(2000)
    page.screenshot(path="verification/screenshots/tienda.png")

    # 3. Producto
    page.click("text=Botella de Bambú")
    page.wait_for_timeout(2000)
    page.screenshot(path="verification/screenshots/producto.png")

    # 4. Agregar al carrito
    page.click("text=Agregar al Carrito")
    page.wait_for_timeout(2000)

    # 5. Carrito
    page.goto("http://localhost:8000/carrito")
    page.wait_for_timeout(2000)
    page.screenshot(path="verification/screenshots/carrito.png")

    # 6. Checkout
    page.click("text=Finalizar Compra")
    page.wait_for_timeout(2000)
    page.screenshot(path="verification/screenshots/checkout.png")

    # 7. Pagar
    visible_inputs = page.locator("input:visible")
    # 0 is search
    visible_inputs.nth(1).fill("Homero")
    visible_inputs.nth(2).fill("Simpson")
    visible_inputs.nth(3).fill("Av. Siempre Viva 123")
    visible_inputs.nth(4).fill("987654321")
    page.locator("select").select_option(label="Miraflores")

    page.wait_for_timeout(1000)
    page.click("button:has-text('Pagar')")
    page.wait_for_timeout(2000)
    page.screenshot(path="verification/screenshots/success.png")

if __name__ == "__main__":
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context(
            record_video_dir="verification/videos"
        )
        page = context.new_page()
        try:
            run_cuj(page)
        finally:
            context.close()
            browser.close()
