import type { TSESTree } from '@typescript-eslint/utils'

export const stringValue = (node: TSESTree.Node | null): string | null => {
  if (node === null) return null
  if (node.type === 'Literal' && typeof node.value === 'string') return node.value
  if (node.type === 'TemplateLiteral') return node.quasis.map((quasi) => quasi.value.cooked ?? quasi.value.raw).join(' ')
  return null
}

export const attributeName = (node: TSESTree.JSXAttribute): string | null => {
  const { name } = node
  if (name.type === 'JSXIdentifier') return name.name
  return null
}

export const enclosingClassNameAttribute = (node: TSESTree.Node): TSESTree.JSXAttribute | null => {
  let current: TSESTree.Node | null | undefined = node.parent
  while (current !== null && current !== undefined) {
    if (current.type === 'JSXAttribute' && attributeName(current) === 'className') return current
    if (current.type === 'JSXElement' || current.type === 'JSXFragment' || current.type === 'Program') return null
    current = current.parent
  }
  return null
}

const CLASS_HELPERS = new Set(['cn', 'clsx', 'classNames', 'cx', 'twMerge', 'cva'])

export const isClassHelperArgument = (node: TSESTree.Node): boolean => {
  const parent = node.parent
  if (parent === undefined) return false
  if (parent.type !== 'CallExpression') return false
  const callee = parent.callee
  const name =
    callee.type === 'Identifier'
      ? callee.name
      : callee.type === 'MemberExpression' && callee.property.type === 'Identifier'
        ? callee.property.name
        : null
  if (name === null || CLASS_HELPERS.has(name) === false) return false
  if (parent.arguments.includes(node as TSESTree.CallExpressionArgument) === false) return false
  return findTemplateTag(parent) === null
}

const findTemplateTag = (node: TSESTree.Node): string | null => {
  let current: TSESTree.Node | null | undefined = node
  while (current !== null && current !== undefined) {
    if (current.parent?.type === 'TaggedTemplateExpression') {
      const tag = current.parent.tag
      if (tag.type === 'Identifier') return tag.name
      if (tag.type === 'MemberExpression' && tag.property.type === 'Identifier') return tag.property.name
    }
    current = current.parent
  }
  return null
}
