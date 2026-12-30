// Works the plugin in a real Laravel app with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk } from "../automatio-php/testing/desk-check.mjs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();
let page;

async function signIn(name) {
  page = await (await browser.newContext({ viewport: { width: 1360, height: 900 }, colorScheme: "light" })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/admin/login`);
  await page.locator('input[type="email"]').fill(`${name}@example.org`);
  await page.locator('input[type="password"]').fill("Test-password-1");
  await page.locator('button[type="submit"]').first().click();
  await page.waitForURL((url) => !url.pathname.endsWith("/login"));
  return page;
}

const read = (page) =>
  page.evaluate(async () => {
    const headers = { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content ?? "", Accept: "application/json" };
    const response = await fetch("/admin/automatio/desk", { method: "POST", headers, body: new URLSearchParams({ do: "read", text: "https://example.com" }) });
    return [response.status, await response.text()];
  });

try {
  const editor = await signIn("editor");
  // Through the menu, which loads the page without a page load.
  await editor.getByRole("link", { name: "Research" }).first().click();
  await editor.locator(".automatio-desk__text").waitFor();
  assert.equal(await editor.locator(".automatio-desk__text").count(), 1);
  const saved = await checkDesk(editor, { shot: "shots/panel.png" });
  assert.match(saved.message, /Saved as a draft/);
  await editor.goto(saved.url);
  await editor.getByText("moves heat instead").first().waitFor();
  assert.equal(await editor.getByRole("switch", { name: "Published" }).getAttribute("aria-checked"), "false");
  await editor.screenshot({ path: "shots/draft.png" });
  assert.match((await read(editor))[1], /for examples/);
  // With the cookies of the person, but not from a page of the app. (Laravel 13 trusts the browser's word for "same origin".)
  const forged = await editor.request.post(`${base}/admin/automatio/desk`, { form: { do: "read", text: "https://example.com" }, headers: { Accept: "application/json" } });
  assert.equal(forged.status(), 419);

  // The action on a record: the queue saves the answer into the field.
  await editor.goto(`${base}/admin/companies`);
  await editor.getByRole("button", { name: "Research" }).first().click();
  const question = editor.getByRole("dialog").locator("textarea");
  await question.waitFor();
  assert.equal(await question.inputValue(), "What does Example Heat Pumps make, and who buys it?");
  await editor.waitForTimeout(700);
  await editor.screenshot({ path: "shots/action.png" });
  await editor.getByRole("dialog").getByRole("button", { name: "Start" }).click();
  await editor.getByText("The agent is working").waitFor();
  await editor.getByRole("cell", { name: /Heat pumps|moves heat/ }).first().waitFor({ timeout: 60_000 });
  await editor.goto(`${base}/admin/companies/1/edit`);
  assert.match(await editor.locator("textarea").inputValue(), /moves heat instead/);

  const dark = await (await browser.newContext({ viewport: { width: 1360, height: 900 }, colorScheme: "dark", storageState: await editor.context().storageState() })).newPage();
  await dark.goto(`${base}/admin/automatio-research`);
  await dark.locator(".automatio-desk__text").waitFor();
  await dark.screenshot({ path: "shots/dark.png" });

  // A person the app does not allow has no menu entry, no page and no answer.
  const reader = await signIn("reader");
  assert.equal(await reader.getByRole("link", { name: "Research" }).count(), 0);
  assert.equal((await reader.request.get(`${base}/admin/automatio-research`)).status(), 403);
  assert.equal((await read(reader))[0], 403);
  console.log("The plugin works in Filament.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" }).catch(() => {});
  throw error;
} finally {
  await browser.close();
}
