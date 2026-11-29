import { describe, expect, it } from 'vitest'
import { llfunnelPlaywrightFixture } from '../../src/opt-in.js'
import type { PlaywrightFixtureOptions } from '../../src/opt-in.js'
import { lint } from './lint.js'

describe('llfunnelPlaywrightFixture', () => {
  it('requires fixtureModule', () => {
    expect(() => llfunnelPlaywrightFixture({} as PlaywrightFixtureOptions)).toThrow(/fixtureModule/)
  })

  it('rejects imports from @playwright/test in a spec', () => {
    const messages = lint(
      llfunnelPlaywrightFixture({ fixtureModule: '../../fixtures' }),
      "import { expect, test } from '@playwright/test'\n",
      'e2e/tests/login.spec.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-imports'])
    expect(messages[0]?.message).toContain('Import test and expect from ../../fixtures')
  })

  it('accepts imports from the fixture module', () => {
    const messages = lint(
      llfunnelPlaywrightFixture({ fixtureModule: '../../fixtures' }),
      "import { expect, test } from '../../fixtures'\n",
      'e2e/tests/login.spec.ts',
    )

    expect(messages).toEqual([])
  })

  it('accepts @playwright/test outside the spec files', () => {
    const messages = lint(
      llfunnelPlaywrightFixture({ fixtureModule: '../../fixtures' }),
      "import { expect, test } from '@playwright/test'\n",
      'src/App.tsx',
    )

    expect(messages).toEqual([])
  })

  it('rejects a configured forbidden module', () => {
    const messages = lint(
      llfunnelPlaywrightFixture({
        fixtureModule: '../../fixtures',
        forbiddenModules: ['playwright/test'],
      }),
      "import { test } from 'playwright/test'\n",
      'e2e/tests/login.spec.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-imports'])
  })
})
