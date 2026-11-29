import { ESLintUtils, type TSESTree } from '@typescript-eslint/utils'
import { enclosingClassNameAttribute, isClassHelperArgument, stringValue } from '../lib/strings.js'
import { findPaletteUtilities } from '../lib/tokens.js'

const DEFAULT_PALETTE =
  '(?:bg|text|border|ring|outline|divide|from|via|to|fill|stroke|shadow|decoration|accent|caret|placeholder)-(?:white|black|(?:slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)-\\d{2,3})'

export interface PaletteOptions {
  palette?: string
}

export const noTailwindPalette = ESLintUtils.RuleCreator.withoutDocs({
  meta: {
    type: 'problem' as const,
    docs: {
      description: 'Disallow raw Tailwind palette utilities in favour of semantic color tokens.',
    },
    messages: {
      palette:
        'No raw palette class: "{{token}}" names a color, not a role. Use a semantic token from the theme (background, foreground, muted, primary, destructive, ...).',
    },
    schema: [
      {
        type: 'object',
        properties: { palette: { type: 'string' } },
        additionalProperties: false,
      },
    ],
  },
  defaultOptions: [{}],
  create(context) {
    const [options] = context.options as [PaletteOptions | undefined]
    const palette = new RegExp(options?.palette ?? DEFAULT_PALETTE)

    const check = (node: TSESTree.Node): void => {
      const value = stringValue(node)
      if (value === null) return
      if (enclosingClassNameAttribute(node) === null && isClassHelperArgument(node) === false) return

      for (const { token } of findPaletteUtilities(value, palette)) {
        context.report({ node, messageId: 'palette', data: { token: token.raw } })
      }
    }

    return {
      Literal: (node) => node.type === 'Literal' && check(node),
      TemplateLiteral: (node) => check(node),
    }
  },
})
