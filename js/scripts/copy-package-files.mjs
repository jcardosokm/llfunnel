import { cpSync } from 'node:fs'

cpSync(new URL('../../recipes/', import.meta.url), new URL('../recipes/', import.meta.url), {
  recursive: true,
})

for (const file of ['README.md', 'LICENSE']) {
  cpSync(new URL(`../../${file}`, import.meta.url), new URL(`../${file}`, import.meta.url))
}
