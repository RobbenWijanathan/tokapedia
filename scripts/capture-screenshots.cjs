const assert = require('node:assert/strict');
const fs = require('node:fs/promises');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
const { chromium } = require('playwright');

const root = path.resolve(__dirname, '..');
const base = process.env.CAPTURE_BASE_URL || 'http://127.0.0.1:8001';
const target = new URL(base);
assert.equal(target.hostname, '127.0.0.1');
assert.equal(target.port, '8001', 'Capture only the separate preview server on port 8001.');
const output = path.join(root, 'docs/screenshots');
const primary = [];
const additional = [];
const errors = [];
const fixtureEnv = {
    ...process.env,
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: path.join(root, 'docs/work/assignment-preview.sqlite'),
    DB_URL: '',
    SESSION_DRIVER: 'file',
    CACHE_STORE: 'file',
};

function fixture(action) {
    return execFileSync(process.env.PHP_BINARY || 'php', ['scripts/capture-fixtures.php', action], {
        cwd: root, env: fixtureEnv, windowsHide: true, encoding: 'utf8',
    });
}

(async () => {
    await fs.mkdir(path.join(output, 'additional'), { recursive: true });
    const options = { headless: true };
    if (process.env.BROWSER_EXECUTABLE) options.executablePath = process.env.BROWSER_EXECUTABLE;
    const browser = await chromium.launch(options);
    try {
        const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
        const page = await context.newPage();
        page.on('pageerror', error => errors.push(error.message));
        page.on('requestfailed', request => errors.push('Failed request: ' + request.url()));
        page.on('request', request => {
            if (new URL(request.url()).origin !== target.origin) errors.push('External asset: ' + request.url());
        });
        const go = async url => {
            const response = await page.goto(base + url, { waitUntil: 'networkidle' });
            assert(response.status() < 500, 'Server error at ' + url);
            return response;
        };
        const submit = async button => {
            await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), button.click()]);
        };
        const login = async (name, password) => {
            await go('/login');
            await page.locator('#login').fill(name);
            await page.locator('#password').fill(password);
            await submit(page.getByRole('button', { name: 'Login', exact: true }));
            assert.equal(new URL(page.url()).pathname, '/');
        };
        const logout = async () => submit(page.getByRole('button', { name: 'Logout', exact: true }));
        const capture = async (name, title, reference, pdfPage, usage, appendix = false) => {
            const file = (appendix ? 'additional/' : '') + name + '.png';
            await page.screenshot({ path: path.join(output, file), fullPage: true });
            const body = await page.locator('body').innerText();
            assert(!/33[½]|33-half|33half|vinyl|keep records playing|kind of blue|in rainbows/i.test(body), 'Old branding on ' + title);
            const broken = await page.locator('img').evaluateAll(images => images.filter(image => !image.complete || !image.naturalWidth).map(image => image.src));
            assert.deepEqual(broken, [], 'Broken images on ' + title);
            assert.equal(await page.locator('footer img[alt="TokAPedia"]').count(), 1);
            const entry = { file, title, reference, pdf_page: pdfPage, usage, url: new URL(page.url()).pathname };
            (appendix ? additional : primary).push(entry);
            console.log('Captured ' + file);
        };

        await go('/login');
        await capture('01-login', 'Login', 'Figure 1', '3', 'Enter an email address or username and the matching password. Successful login opens Home.');
        await page.locator('#login').fill('admin.tokapedia');
        await page.locator('#password').fill('incorrect-password');
        await submit(page.getByRole('button', { name: 'Login', exact: true }));
        assert((await page.getByRole('alert').innerText()).includes('incorrect'));
        await capture('02-login-error', 'Login with incorrect credentials', 'Figure 2', '4', 'Invalid credentials show an error and keep the password field empty.');
        await go('/register');
        await capture('03-register', 'Register', 'Figure 3', '5', 'Complete username, full name, unique email, password of at least eight characters and address.');
        await page.locator('#username').fill('dimas.member');
        await page.locator('#full_name').fill('Dimas Anugrah');
        await page.locator('#email').fill('dimas@example.test');
        await page.locator('#password').fill('short');
        await page.locator('#password').evaluate(input => input.removeAttribute('minlength'));
        await page.locator('#address').fill('Jl. Anggrek 12, Bandung');
        await submit(page.getByRole('button', { name: 'Register', exact: true }));
        assert((await page.getByRole('alert').innerText()).includes('8 characters'));
        await capture('04-register-error', 'Register with validation error', 'Figure 4', '5', 'The server rejects a short password and retains the other submitted fields.');

        await go('/search?keyword=Headphones');
        await go('/');
        assert.equal(await page.locator('.product-card').count(), 5);
        const rows = await page.locator('.product-card').evaluateAll(cards => cards.slice(0, 4).map(card => Math.round(card.getBoundingClientRect().top)));
        assert.equal(new Set(rows).size, 1, 'Four desktop columns are required.');
        await capture('05-home-guest', 'Home as Guest', 'Figure 5', '7', 'Browse product image, name, category, price and stock. Detail opens a product. The last search appears above the search bar.');
        await login('raka.member', 'MemberPass123!');
        await capture('06-home-member', 'Home as Member', 'Figure 6', '7', 'Member navigation adds Cart and History, with the username and Logout on the right. Add to Cart appears below Detail.');
        await logout();
        await login('admin.tokapedia', 'AdminPass123!');
        await capture('07-home-admin', 'Home as Admin', 'Figure 7', '8', 'Admin navigation includes Manage Product and Manage Category. Purchase controls are for Members.');
        await go('/search?keyword=Headphones');
        await capture('08-search-results', 'Search Product', 'Figure 8', '8', 'Search by product name. Matching cards show image, name, category, price, stock and Detail.');
        await go('/search?keyword=unfindable');
        await capture('09-search-no-results', 'Search Product without matches', 'Figure 9 (first occurrence)', '9', 'The submitted keyword stays visible and the page reports that no products were found.');

        await logout();
        await login('raka.member', 'MemberPass123!');
        await go('/products/PR001');
        await page.locator('#quantity').fill('5');
        await capture('10-detail-member', 'Product Detail as Member', 'Figure 9 (second occurrence)', '9-10', 'Read the description and stock, then enter a quantity beside Add to Cart. An omitted quantity defaults to one.');
        await logout();
        await go('/products/PR001');
        await capture('11-detail-guest', 'Product Detail as Guest', 'Figure 10', '10', 'Guests see Login to Buy in place of the purchase form.');
        await login('raka.member', 'MemberPass123!');
        await go('/products/PR001');
        await page.locator('#quantity').fill('999');
        await page.locator('#quantity').evaluate(input => input.removeAttribute('max'));
        await submit(page.getByRole('button', { name: 'Add to Cart', exact: true }));
        assert((await page.getByRole('alert').innerText()).includes('Insufficient'));
        await capture('12-detail-quantity-error', 'Product Detail with quantity error', 'Figure 11', '10', 'The server rejects quantities above available stock without changing the cart.');
        await page.locator('#quantity').fill('5');
        await submit(page.getByRole('button', { name: 'Add to Cart', exact: true }));
        await capture('13-cart', 'Cart', 'Figure 12', '11', 'Edit a quantity and choose Update, use Delete to remove a row, or choose Checkout. Subtotals and total are calculated on the server.');
        await page.locator('input[name="quantity"]').fill('0');
        await page.locator('input[name="quantity"]').evaluate(input => input.removeAttribute('min'));
        await submit(page.getByRole('button', { name: 'Update', exact: true }));
        await capture('05-cart-error', 'Cart quantity validation', 'Cart quantity rule', '10', 'A zero quantity is rejected and the stored quantity is preserved.', true);
        await submit(page.getByRole('button', { name: 'Delete', exact: true }));
        await go('/cart');
        await capture('14-cart-empty', 'Empty Cart', 'Figure 13', '11', 'The page displays Cart is empty when the member has no cart rows.');
        await go('/products/PR001');
        await page.locator('#quantity').fill('5');
        await submit(page.getByRole('button', { name: 'Add to Cart', exact: true }));
        await go('/checkout');
        assert.equal(await page.locator('#shipping_address').inputValue(), 'Jl. Cempaka Putih 18, Jakarta Pusat');
        await capture('15-checkout', 'Checkout', 'Figure 14', '12', 'Review product, price, quantity, subtotal and total. Keep or change the prefilled shipping address, then select Process Checkout.');
        await page.locator('#shipping_address').fill('Jl. Melati 12, Jakarta Selatan');
        await submit(page.getByRole('button', { name: 'Process Checkout', exact: true }));
        await capture('16-receipt', 'Transaction Receipt', 'Figure 15', '12', 'The receipt shows transaction ID, date, total and purchased product names, prices, quantities and subtotals. View History and Back to Home provide navigation.');
        await go('/history');
        assert.equal(await page.locator('tbody tr').count(), 3);
        await capture('17-history', 'Transaction History', 'Figure 16', '13', 'Only purchases by the current member appear. Detail reopens the chosen receipt. This capture includes the purchase just completed through Checkout.');

        await logout();
        await login('admin.tokapedia', 'AdminPass123!');
        await go('/manage/products');
        await capture('18-manage-product', 'Manage Product', 'Figure 17', '13', 'Admins see product ID, name, category, price, stock and Update. Create Product opens the creation form.');
        await go('/manage/products/create');
        await capture('19-create-product', 'Create Product', 'Figure 18', '14', 'Complete name, description, price, stock, category and image, then choose Save Product.');
        await go('/manage/products/PR002/edit');
        await capture('20-update-product', 'Update Product', 'Figure 19', '14', 'The form contains existing values. Leave the image field empty to retain the current image, or upload a replacement.');
        await page.locator('#description').fill('A comfortable grey hoodie for everyday wear.');
        await submit(page.getByRole('button', { name: 'Update Product', exact: true }));
        await go('/manage/categories');
        await capture('21-manage-category', 'Manage Category', 'Figure 20', '15', 'Create a category on the left. On the right, edit a category name and select the Save button for that row.');
        await go('/profile');
        await capture('22-profile', 'Profile', 'Figure 21', '15-16', 'Edit username, full name, unique email and address, then choose Update Profile. Role is read-only.');

        await page.locator('#email').fill('member@tokapedia.test');
        await submit(page.getByRole('button', { name: 'Update Profile', exact: true }));
        await capture('08-profile-error', 'Profile validation', 'Profile and unique email rules', '15', 'A duplicate email is rejected, and the role cannot be changed through the form.', true);
        await go('/manage/products/create');
        await page.locator('form[enctype]').evaluate(form => { form.noValidate = true; });
        await submit(page.getByRole('button', { name: 'Save Product', exact: true }));
        await capture('06-create-product-error', 'Create Product validation', 'Required product fields', '14', 'The server reports missing product fields, even when browser validation is bypassed.', true);
        await go('/manage/products/create');
        await page.locator('#name').fill('Desktop Organizer');
        await page.locator('#description').fill('A compact organizer for a study desk.');
        await page.locator('#price').fill('125000');
        await page.locator('#stock').fill('8');
        await page.locator('#category_id').selectOption('CA003');
        await page.locator('#image').setInputFiles(path.join(root, 'public/assets/products/desk-lamp.jpg'));
        await submit(page.getByRole('button', { name: 'Save Product', exact: true }));
        await go('/products/PR006');
        assert(await page.locator('.detail-image').evaluate(image => image.complete && image.naturalWidth > 0));
        await go('/manage/categories');
        await page.locator('form').filter({ has: page.locator('#category-name') }).evaluate(form => { form.noValidate = true; });
        await submit(page.locator('form').filter({ has: page.locator('#category-name') }).getByRole('button', { name: 'Save', exact: true }));
        await capture('07-category-error', 'Category validation', 'Required category names', '15', 'A blank category name is rejected by the server.', true);
        const csrf = await page.request.post(base + '/manage/categories', { form: { name: 'Missing token' } });
        assert.equal(csrf.status(), 419);

        await logout();
        await go('/register');
        for (const [id, value] of Object.entries({ username: 'dimas.member', full_name: 'Dimas Anugrah', email: 'dimas@example.test', password: 'Password123!', address: 'Jl. Anggrek 12, Bandung' })) {
            await page.locator('#' + id).fill(value);
        }
        await submit(page.getByRole('button', { name: 'Register', exact: true }));
        assert.equal(new URL(page.url()).pathname, '/');
        await go('/history');
        await capture('02-history-empty', 'Empty Transaction History', 'No-transactions rule', '13', 'A newly registered member sees a no-transactions message.', true);
        assert.equal((await go('/manage/products')).status(), 403);
        await go('/profile');
        await page.locator('#full_name').fill('Dimas Anugrah Updated');
        await submit(page.getByRole('button', { name: 'Update Profile', exact: true }));
        assert((await page.getByRole('status').innerText()).includes('updated'));
        await go('/search');
        await page.locator('#keyword').evaluate(input => input.removeAttribute('required'));
        await submit(page.getByRole('button', { name: 'Search', exact: true }));
        await capture('04-search-error', 'Empty search validation', 'Search must not be empty', '8', 'Submitting an empty search displays server validation feedback.', true);
        await go('/checkout');
        assert.equal(new URL(page.url()).pathname, '/cart');

        await page.setViewportSize({ width: 390, height: 844 });
        await go('/');
        await page.getByRole('button', { name: 'Toggle navigation' }).click();
        await page.locator('#navigation.show').waitFor({ state: 'visible' });
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
        await page.screenshot({ path: path.join(root, 'docs/work/mobile-review.png') });
        await page.setViewportSize({ width: 1280, height: 900 });

        fixture('empty-catalogue');
        await go('/');
        await capture('01-home-empty', 'Empty Home catalogue', 'No-products rule', '5', 'Home shows a no-products message while keeping search available.', true);
        await logout();
        await login('admin.tokapedia', 'AdminPass123!');
        await go('/manage/products');
        await capture('03-manage-product-empty', 'Empty Manage Product', 'No-products rule', '13', 'The no-products state retains the Create Product action.', true);
        fixture('reset');

        assert.equal(primary.length, 22);
        assert.equal(additional.length, 8);
        additional.sort((a, b) => a.file.localeCompare(b.file));
        await fs.writeFile(path.join(output, 'manifest.json'), JSON.stringify(primary, null, 2));
        await fs.writeFile(path.join(output, 'additional/manifest.json'), JSON.stringify(additional, null, 2));
        assert.deepEqual(errors, []);
        console.log(JSON.stringify({ result: 'PASS', pdf_screens: primary.length, additional_states: additional.length, javascript_or_request_errors: errors, csrf_status: csrf.status(), demo_restored: true }, null, 2));
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
