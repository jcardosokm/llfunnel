export interface Violation {
  file: string
  line?: number
  message: string
}

export interface CheckContext {
  root: string
  args: string[]
}

export interface Check {
  name: string
  summary: string
  run: (context: CheckContext) => Violation[] | Promise<Violation[]>
}

export const formatViolation = (rule: string, violation: Violation): string => {
  const location = violation.line === undefined ? violation.file : `${violation.file}:${violation.line}`
  return `llfunnel/${rule}: ${location} ${violation.message}`
}
