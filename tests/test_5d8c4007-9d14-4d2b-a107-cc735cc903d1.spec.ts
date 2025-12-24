
import { test } from '@playwright/test';
import { expect } from '@playwright/test';

test('Test_2025-12-19', async ({ page, context }) => {
  
    // Navigate to URL
    await page.goto('http://localhost/choose/php/seed_test_teacher.php');

    // Navigate to URL
    await page.goto('http://localhost/choose/login.php');

    // Click element
    await page.click('input[value="teacher"]');

    // Fill input field
    await page.fill('input[name="id"]', 'T999');

    // Fill input field
    await page.fill('input[name="password"]', '123456');

    // Click element
    await page.click('button[type="submit"]');

    // Navigate to URL
    await page.goto('http://localhost/choose/add_course_new.php');

    // Fill input field
    await page.fill('input[name="course_name"]', 'Test Course 101');

    // Select option
    await page.selectOption('select[name="up_limit"]', '150');

    // Fill input field
    await page.fill('textarea[name="description"]', 'This is a test course for QA.');

    // Click element
    await page.click('input[type="submit"]');
});