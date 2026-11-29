import { ESLintUtils, type TSESTree } from '@typescript-eslint/utils'

const DEFAULT_CLIENTS = ['fetch', 'apiClient']
const DEFAULT_HOOKS = ['useEffect', 'useLayoutEffect']

export interface FetchInEffectOptions {
  clientNames?: string[]
  hookNames?: string[]
}

const clientName = (callee: TSESTree.CallExpression['callee']): string | null => {
  if (callee.type === 'Identifier') return callee.name
  if (callee.type === 'MemberExpression' && callee.object.type === 'Identifier') return callee.object.name
  return null
}

const hookName = (callee: TSESTree.CallExpression['callee']): string | null => {
  if (callee.type === 'Identifier') return callee.name
  if (callee.type === 'MemberExpression' && callee.property.type === 'Identifier') return callee.property.name
  return null
}

const enclosingEffect = (node: TSESTree.Node, hooks: Set<string>): string | null => {
  let child: TSESTree.Node = node
  let current: TSESTree.Node | null | undefined = node.parent
  while (current !== null && current !== undefined) {
    if (current.type === 'CallExpression') {
      const [callback] = current.arguments
      if (
        callback !== undefined &&
        callback === child &&
        (callback.type === 'ArrowFunctionExpression' || callback.type === 'FunctionExpression')
      ) {
        const name = hookName(current.callee)
        if (name !== null && hooks.has(name)) return name
      }
    }
    child = current
    current = current.parent
  }
  return null
}

export const noFetchInEffect = ESLintUtils.RuleCreator.withoutDocs({
  meta: {
    type: 'problem' as const,
    docs: {
      description: 'Disallow HTTP client calls inside effect callbacks.',
    },
    messages: {
      fetchInEffect:
        'Do not call {{client}}() inside {{hook}}(): move the request into the query layer, not into an effect.',
    },
    schema: [
      {
        type: 'object',
        properties: {
          clientNames: { type: 'array', items: { type: 'string' }, minItems: 1 },
          hookNames: { type: 'array', items: { type: 'string' }, minItems: 1 },
        },
        additionalProperties: false,
      },
    ],
  },
  defaultOptions: [{}],
  create(context) {
    const [options] = context.options as [FetchInEffectOptions | undefined]
    const clients = new Set(options?.clientNames ?? DEFAULT_CLIENTS)
    const hooks = new Set(options?.hookNames ?? DEFAULT_HOOKS)

    return {
      CallExpression: (node) => {
        const client = clientName(node.callee)
        if (client === null || clients.has(client) === false) return
        const hook = enclosingEffect(node, hooks)
        if (hook === null) return
        context.report({ node, messageId: 'fetchInEffect', data: { client, hook } })
      },
    }
  },
})
