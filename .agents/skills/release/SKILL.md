---
name: release
description: >-
  Cuts a Gutenberg release: changelog, checks, an annotated v-tag, and the
  GitHub release workflow. Use when releasing, tagging, publishing, or
  bumping Gutenberg, or when the user mentions a version, changelog, or
  Packagist.
---

# Release Gutenberg

The package version is the git tag. `composer.json` and `package.json` have no version field. Do not add one. `package.json` stays private.

Gutenberg requires PHP `^8.4`, Illuminate `^13`, and `roots/acorn` `^6`.

## Before the commit

1. Release from `main`. The tree is clean apart from the release edits.
2. In `CHANGELOG.md`, move `## Unreleased` into `## x.y.z - YYYY-MM-DD`. Leave an empty `## Unreleased` section. Keep the existing bullet style.
3. Run `composer test`, `vendor/bin/pint --test`, `composer analyse`, and `npm test`.
4. `composer.lock` is gitignored. Do not commit it.

Use the version the user named. Otherwise pick the next semantic version from the changelog: patch for fixes, minor for compatible additions, major for breaks.

## Tag

Annotated tag, `v` prefix, same number as the changelog heading.

```bash
git tag -a vX.Y.Z -m "Release Gutenberg X.Y.Z."
git push origin HEAD
git push origin vX.Y.Z
```

Push the commit, then the tag. Do not move, delete, or force-push a tag that is already on origin.

## After the tag

`.github/workflows/release.yml` runs on `v*`. It runs the PHP checks and Vitest, then opens the GitHub release with `gutenberg.zip`. The zip is a git archive. There is no built artifact to add. Do not create that release with `gh release create`. Packagist reads the tag, not the zip.

Watch the Release workflow. Fix a failed run with a new commit and a new tag.
