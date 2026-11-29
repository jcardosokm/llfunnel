import { describe, expect, it } from 'vitest'
import { llfunnelSonner } from '../../src/opt-in.js'
import { lint } from './lint.js'

describe('llfunnelSonner', () => {
  it('rejects alert()', () => {
    const messages = lint(llfunnelSonner(), "alert('saved')", 'src/App.tsx')

    expect(messages.map((message) => message.ruleId)).toEqual(['no-alert'])
  })

  it('rejects toast from another package', () => {
    const messages = lint(
      llfunnelSonner(),
      "import { toast } from 'react-toastify'\n",
      'src/App.tsx',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-imports'])
    expect(messages[0]?.message).toContain('Import toast from "sonner" only.')
  })

  it('rejects toast from a project-specific package', () => {
    const messages = lint(
      llfunnelSonner({ forbiddenToastPackages: ['notistack'] }),
      "import { useSnackbar } from 'notistack'\n",
      'src/App.tsx',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-imports'])
  })

  it('rejects <Toaster /> outside the entry file', () => {
    const messages = lint(llfunnelSonner(), 'export const App = () => <Toaster />', 'src/App.tsx')

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-syntax'])
    expect(messages[0]?.message).toBe('Render <Toaster /> only in src/main.tsx.')
  })

  it('accepts sonner toast and <Toaster /> in the entry file', () => {
    const messages = lint(
      llfunnelSonner(),
      "import { Toaster, toast } from 'sonner'\n\nexport const App = () => {\n  toast.success('saved')\n  return <Toaster />\n}\n",
      'src/main.tsx',
    )

    expect(messages).toEqual([])
  })
})
