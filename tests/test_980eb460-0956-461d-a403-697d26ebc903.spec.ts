
import { test } from '@playwright/test';
import { expect } from '@playwright/test';

test('Test_2025-12-19', async ({ page, context }) => {
  
    // Navigate to URL
    await page.goto('http://localhost/choose/php/seed_test_teacher.php');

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
    await page.fill('input[name="course_name"]', 'Delete Test Course');

    // Fill input field
    await page.fill('textarea[name="description"]', 'To be deleted');

    // Click element
    await page.click('input[type="submit"]');

    // Navigate to URL
    await page.goto('http://localhost/choose/my_taught_courses.php');

    // Click element
    await page.click('.op-delete');
});