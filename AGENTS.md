# Rules

## MUST

General

- **ALWAYS** run app/ and api/ commands run from the docker-compose (running outside might cause version issues)
- changes **must** be tested -- api changes → test the endpoint; app → e2e flow
- unless specified otherwise **NEVER** commit with `--no-verify`, the hooks are in place for safety reasons

API

- SQLite is used for testing, where enums **ARE NOT** supported, instead of using enums favor pivot tables with id + value, and create an ENUM within the code to make sure who's reading the code understands what's happening
- Endpoints must follow the path format: `/<context>/[<action>][/<id|slug>]` (e.g. `POST /auth/register`, `GET /user/invites/11`)
- Enums (pivot tables) are manually managed, they don't need auto-increment IDs, nor PHP models, only the ENUM itself + the migration

## Ideally

General

- Use README files to check details on technologies, approaches, methodologies or even functionality context
- When updating project knowledge either functional or technical please update README's or relevant files accordingly
- Code should be framework agnostic and configuration based everywhere as possible
- Whenever theres a module/package that already does X feature, it should be favored over custom code **unless** there's a specific use case which is not supported
