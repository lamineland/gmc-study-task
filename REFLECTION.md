# Reflection

## Challenges

The first real block was Larastan, not Git. PHPStan died at the 128M memory limit, then failed because `OpenApiSpec` read `L5_SWAGGER_CONST_HOST` at analysis time. Raising the memory limit and setting the OpenAPI server URL to `/` made levels 5 and 6 pass. Later, GitHub stopped the review loop: I could leave line comments and push a fix, but I could not approve my own pull request. Working alone, that missing approval is the remaining gap against the session 5 checklist.

## CI

The pipeline caught the deliberate `ProgressTest` change from 67 to 66 and printed the file, line, and actual value. Without CI I would have had to run Pint, PHPStan, and Pest myself on both PHP 8.4 and 8.5, then check that coverage stayed above 60%. The first green feature run took about 42 seconds. Later cached runs finished in about 20 to 30 seconds. Coverage on latest `main` is 94.8%.

## Collaboration and quality

Two branches edited the same README sentence, and the second pull request conflicted. Resolving that merge kept both lines of meaning in one sentence. Review comments on the pending-task filter added the missing OpenAPI query parameter and a `pending=0` test that the first commit had skipped. The README review also caught a docs line that described a filter before it had landed on `main`.
