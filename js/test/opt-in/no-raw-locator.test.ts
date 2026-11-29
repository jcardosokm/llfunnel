import { describe, expect, it } from 'vitest'
import { llfunnelNoRawLocator } from '../../src/opt-in.js'
import { lint } from './lint.js'

describe('llfunnelNoRawLocator', () => {
  it('rejects page.locator()', () => {
    const messages = lint(
      llfunnelNoRawLocator(),
      "test('adds', async ({ page }) => {\n  await page.locator('.add').click()\n})\n",
      'e2e/tests/cart.spec.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-syntax'])
    expect(messages[0]?.message).toBe(
      'Do not call page.locator(); use getByRole, getByLabel or getByTestId.',
    )
  })

  it('rejects this.page.locator()', () => {
    const messages = lint(
      llfunnelNoRawLocator(),
      "class Cart {\n  async add() {\n    await this.page.locator('.add').click()\n  }\n}\n",
      'e2e/tests/cart.spec.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-syntax'])
  })

  it('accepts a role locator', () => {
    const messages = lint(
      llfunnelNoRawLocator(),
      "test('adds', async ({ page }) => {\n  await page.getByRole('button', { name: 'Add' }).click()\n})\n",
      'e2e/tests/cart.spec.ts',
    )

    expect(messages).toEqual([])
  })

  it('rejects locator() on a configured page name', () => {
    const messages = lint(
      llfunnelNoRawLocator({ pageNames: ['ordersPage'] }),
      "ordersPage.locator('.add').click()\n",
      'e2e/tests/cart.spec.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-syntax'])
  })

  it('accepts page.locator() outside the spec files', () => {
    const messages = lint(
      llfunnelNoRawLocator(),
      "page.locator('.add').click()\n",
      'src/App.tsx',
    )

    expect(messages).toEqual([])
  })
})
