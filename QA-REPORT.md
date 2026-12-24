# QA report

Repository: https://github.com/lamineland/gmc-study-task

This work was done alone. A second branch stood in for the peer in sessions 2 and 5. GitHub refused self-approval (`Review Can not approve your own pull request`).

Latest `main` CI: https://github.com/lamineland/gmc-study-task/actions/runs/51674133616  
Coverage on that run: **94.8%**. Local suite: **27 passed, 87 assertions**.

## Tests

| Unit / feature test | What it checks | Result |
| --- | --- | --- |
| `ProgressTest`: returns 0 when there are no tasks | Empty progress stays 0 | Pass |
| `ProgressTest`: rounds the percentage | `2/3` rounds to 67 | Pass |
| `TaskTest`: creates a task | `POST /api/tasks` stores a title | Pass |
| `TaskTest`: rejects a task without a title | Missing title is a validation error | Pass |
| `TaskTest`: marks a task as done | `PATCH /api/tasks/{task}/done` sets `is_done` | Pass |
| `TaskTest`: returns 404 when marking a missing task as done | Unknown id is not found | Pass |
| `TaskTest`: returns the completion percentage | `/api/progress` returns 33 for 1 of 3 done | Pass |
| `TaskControllerTest`: filters pending tasks | `?pending=1` hides completed tasks | Pass |
| `TaskControllerTest`: returns completed tasks when pending is false | `?pending=0` still lists finished work | Pass |
| `TaskControllerTest`: returns 422 when the pending filter is invalid | `pending=maybe` is rejected | Pass |
| `TaskControllerTest`: returns 422 when the title is missing | Create without a title fails | Pass |
| `TaskControllerTest`: returns 404 when deleting a missing task | Delete of an unknown id is not found | Pass |
| `ExampleTest`: `/` and `/tasks` redirect to `/api/tasks` | Browser entry points reach the API | Pass |

Deliberate CI failure: `toBe(67)` was changed to `toBe(66)`.  
Red run: https://github.com/lamineland/gmc-study-task/actions/runs/51668703230  
Log: `Failed asserting that 67 is identical to 66.`  
Green restore: https://github.com/lamineland/gmc-study-task/actions/runs/51668900575

## Linter

| Linter issue (file) | Pint rule reported | Fix commit |
| --- | --- | --- |
| First `vendor/bin/pint --test` on the project | Nothing reported | No change needed |
| `app/Support/Progress.php` (deliberate indent break) | `statement_indentation` | Local only: `vendor/bin/pint` restored the file. The broken indent was never committed. |

Larastan notes, not Pint: the first analyse hit the 128M memory limit. After raising memory, level 5 reported `Constant L5_SWAGGER_CONST_HOST not found` in `app/OpenApi/OpenApiSpec.php`. The server URL was changed to `/`. Levels 5 and 6 then passed.

## Reviews

| Pull request and reviewer | Main feedback | What changed |
| --- | --- | --- |
| [#4](https://github.com/lamineland/gmc-study-task/pull/4) filter pending tasks. Reviewer: same account, standing in for a peer. | OpenAPI did not document `pending`. The tests covered `pending=1` but not `pending=0`. | Commit `9bfea46` added the query parameter and a `pending=0` test. PR merged after CI. Approval was blocked because the author cannot approve their own PR. |
| [#5](https://github.com/lamineland/gmc-study-task/pull/5) README endpoints. Reviewer: same account. | The pending filter was documented before it was on `main`. Updates listed only `PUT`. | Merged `main` after #4, then listed both `PUT` and `PATCH`. PR merged after CI. |

`main` is protected by ruleset **Protect main**: pull request required, one approval, and both `quality (8.4)` and `quality (8.5)`. There is no bypass actor.

`.env` is gitignored and is not in the repository.
