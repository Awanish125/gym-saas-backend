<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gym SaaS API Docs</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f7f8fa;
            --panel: #ffffff;
            --text: #17202a;
            --muted: #617084;
            --line: #dfe5ec;
            --code: #101820;
            --code-text: #edf7ff;
            --accent: #0f766e;
            --accent-soft: #e4f5f3;
            --warn-soft: #fff3d9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.55;
        }

        main {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 56px;
        }

        header {
            display: grid;
            gap: 12px;
            padding: 28px 0 20px;
            border-bottom: 1px solid var(--line);
        }

        h1, h2, h3 {
            margin: 0;
            line-height: 1.2;
            letter-spacing: 0;
        }

        h1 {
            font-size: clamp(2rem, 5vw, 3.25rem);
        }

        h2 {
            font-size: 1.35rem;
            margin-bottom: 12px;
        }

        h3 {
            font-size: 1rem;
            margin: 20px 0 8px;
        }

        p {
            margin: 0;
            color: var(--muted);
        }

        section {
            padding: 28px 0;
            border-bottom: 1px solid var(--line);
        }

        .grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 16px;
        }

        .endpoint {
            display: grid;
            gap: 14px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
            margin-top: 16px;
        }

        .endpoint-title {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .method {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 0 10px;
            border-radius: 6px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: .8rem;
            font-weight: 800;
        }

        code {
            font-family: ui-monospace, SFMono-Regular, Consolas, "Liberation Mono", monospace;
            font-size: .95em;
        }

        pre {
            margin: 0;
            padding: 14px;
            overflow-x: auto;
            background: var(--code);
            color: var(--code-text);
            border-radius: 8px;
            font-size: .88rem;
            line-height: 1.55;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .94rem;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-weight: 700;
        }

        .note {
            background: var(--warn-soft);
            border: 1px solid #f2d28b;
            border-radius: 8px;
            padding: 12px 14px;
            color: #62460a;
        }

        .toc {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .toc a {
            display: inline-flex;
            padding: 8px 10px;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--text);
            text-decoration: none;
            background: var(--panel);
        }

        @media (max-width: 640px) {
            main {
                width: min(100% - 20px, 1120px);
                padding-top: 12px;
            }

            .endpoint {
                padding: 14px;
            }

            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Gym SaaS API Docs</h1>
        <p>Base URL: <code>{{ url('/api') }}</code></p>
        <div class="toc" aria-label="API sections">
            <a href="#auth">Auth</a>
            <a href="#tenant">Tenants</a>
            <a href="#roles">Roles</a>
            <a href="#errors">Errors</a>
        </div>
    </header>

    <section>
        <h2>Headers</h2>
        <div class="grid">
            <div class="card">
                <h3>Public Requests</h3>
                <pre><code>Accept: application/json
Content-Type: application/json</code></pre>
            </div>
            <div class="card">
                <h3>Protected Requests</h3>
                <pre><code>Accept: application/json
Content-Type: application/json
Authorization: Bearer {token}</code></pre>
            </div>
        </div>
    </section>

    <section id="auth">
        <h2>Auth</h2>

        <article class="endpoint">
            <div class="endpoint-title">
                <span class="method">POST</span>
                <h3><code>/api/auth/setup-super-admin</code></h3>
            </div>
            <p>Creates the first platform super admin. This endpoint returns <code>409</code> after a super admin already exists.</p>

            <h3>Request Body</h3>
            <table>
                <thead>
                <tr><th>Field</th><th>Rules</th><th>Required</th></tr>
                </thead>
                <tbody>
                <tr><td><code>name</code></td><td>string, max 255</td><td>Yes</td></tr>
                <tr><td><code>email</code></td><td>email, max 255, unique in users</td><td>Yes</td></tr>
                <tr><td><code>phone</code></td><td>string, max 20</td><td>No</td></tr>
                <tr><td><code>password</code></td><td>string, min 8, confirmed</td><td>Yes</td></tr>
                <tr><td><code>password_confirmation</code></td><td>must match password</td><td>Yes</td></tr>
                <tr><td><code>device_name</code></td><td>string, max 255</td><td>No</td></tr>
                </tbody>
            </table>

            <h3>Example</h3>
            <pre><code>curl -X POST "{{ url('/api/auth/setup-super-admin') }}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Platform Admin",
    "email": "admin@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "local"
  }'</code></pre>

            <h3>Success Response: 201</h3>
            <pre><code>{
  "message": "Super admin created.",
  "token_type": "Bearer",
  "expires_in": 86400,
  "access_token": "jwt.access.token",
  "user": {
    "id": "uuid",
    "tenant_id": null,
    "branch_id": null,
    "name": "Platform Admin",
    "email": "admin@example.com",
    "phone": null,
    "role": "SUPER_ADMIN",
    "is_active": true,
    "created_at": "2026-05-29T00:00:00.000000Z",
    "updated_at": "2026-05-29T00:00:00.000000Z"
  }
}</code></pre>
        </article>

        <article class="endpoint">
            <div class="endpoint-title">
                <span class="method">POST</span>
                <h3><code>/api/auth/login</code></h3>
            </div>
            <p>Logs in an active user and returns a Passport bearer token.</p>

            <h3>Request Body</h3>
            <table>
                <thead>
                <tr><th>Field</th><th>Rules</th><th>Required</th></tr>
                </thead>
                <tbody>
                <tr><td><code>email</code></td><td>email</td><td>Yes</td></tr>
                <tr><td><code>password</code></td><td>string</td><td>Yes</td></tr>
                <tr><td><code>device_name</code></td><td>string, max 255</td><td>No</td></tr>
                </tbody>
            </table>

            <h3>Example</h3>
            <pre><code>curl -X POST "{{ url('/api/auth/login') }}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123",
    "device_name": "local"
  }'</code></pre>

            <h3>Success Response: 200</h3>
            <pre><code>{
  "message": "Logged in.",
  "token_type": "Bearer",
  "expires_in": 86400,
  "access_token": "jwt.access.token",
  "user": {
    "id": "uuid",
    "tenant_id": null,
    "branch_id": null,
    "name": "Platform Admin",
    "email": "admin@example.com",
    "phone": null,
    "role": "SUPER_ADMIN",
    "is_active": true,
    "created_at": "2026-05-29T00:00:00.000000Z",
    "updated_at": "2026-05-29T00:00:00.000000Z"
  }
}</code></pre>
        </article>

        <article class="endpoint">
            <div class="endpoint-title">
                <span class="method">GET</span>
                <h3><code>/api/auth/me</code></h3>
            </div>
            <p>Returns the authenticated user with loaded tenant and branch when they exist.</p>

            <h3>Example</h3>
            <pre><code>curl "{{ url('/api/auth/me') }}" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {token}"</code></pre>

            <h3>Success Response: 200</h3>
            <pre><code>{
  "user": {
    "id": "uuid",
    "tenant_id": null,
    "branch_id": null,
    "name": "Platform Admin",
    "email": "admin@example.com",
    "phone": null,
    "role": "SUPER_ADMIN",
    "is_active": true,
    "tenant": null,
    "branch": null,
    "created_at": "2026-05-29T00:00:00.000000Z",
    "updated_at": "2026-05-29T00:00:00.000000Z"
  }
}</code></pre>
        </article>

        <article class="endpoint">
            <div class="endpoint-title">
                <span class="method">POST</span>
                <h3><code>/api/auth/logout</code></h3>
            </div>
            <p>Revokes the current Passport access token.</p>

            <h3>Example</h3>
            <pre><code>curl -X POST "{{ url('/api/auth/logout') }}" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {token}"</code></pre>

            <h3>Success Response: 200</h3>
            <pre><code>{
  "message": "Logged out."
}</code></pre>
        </article>
    </section>

    <section id="tenant">
        <h2>Tenants</h2>

        <article class="endpoint">
            <div class="endpoint-title">
                <span class="method">POST</span>
                <h3><code>/api/tenants</code></h3>
            </div>
            <p>Creates a gym tenant. Requires a valid Passport token for a <code>SUPER_ADMIN</code> user.</p>

            <h3>Request Body</h3>
            <table>
                <thead>
                <tr><th>Field</th><th>Rules</th><th>Required</th></tr>
                </thead>
                <tbody>
                <tr><td><code>name</code></td><td>string, max 255</td><td>Yes</td></tr>
                <tr><td><code>email</code></td><td>email, max 255, unique in tenants</td><td>Yes</td></tr>
                <tr><td><code>phone</code></td><td>string, max 20</td><td>No</td></tr>
                <tr><td><code>logo</code></td><td>string, max 500</td><td>No</td></tr>
                <tr><td><code>status</code></td><td>ACTIVE or INACTIVE</td><td>No</td></tr>
                <tr><td><code>subscription_status</code></td><td>ACTIVE, INACTIVE, EXPIRED, or CANCELLED</td><td>No</td></tr>
                </tbody>
            </table>

            <h3>Example</h3>
            <pre><code>curl -X POST "{{ url('/api/tenants') }}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "name": "Downtown Gym",
    "email": "owner@downtowngym.test",
    "phone": "9876543210"
  }'</code></pre>

            <h3>Success Response: 201</h3>
            <pre><code>{
  "message": "Tenant created.",
  "tenant": {
    "id": "uuid",
    "name": "Downtown Gym",
    "email": "owner@downtowngym.test",
    "phone": "9876543210",
    "logo": null,
    "status": "ACTIVE",
    "subscription_status": "ACTIVE",
    "created_at": "2026-05-29T00:00:00.000000Z",
    "updated_at": "2026-05-29T00:00:00.000000Z"
  }
}</code></pre>
        </article>
    </section>

    <section id="roles">
        <h2>Roles And Tenant Rules</h2>
        <table>
            <thead>
            <tr><th>Role</th><th>tenant_id</th><th>branch_id</th></tr>
            </thead>
            <tbody>
            <tr><td><code>SUPER_ADMIN</code></td><td>NULL</td><td>NULL</td></tr>
            <tr><td><code>GYM_OWNER</code></td><td>Required</td><td>NULL</td></tr>
            <tr><td><code>BRANCH_MANAGER</code></td><td>Required</td><td>Required</td></tr>
            <tr><td><code>TRAINER</code></td><td>Required</td><td>Required</td></tr>
            <tr><td><code>MEMBER</code></td><td>Required</td><td>Required</td></tr>
            </tbody>
        </table>
    </section>

    <section id="errors">
        <h2>Error Responses</h2>
        <div class="grid">
            <div class="card">
                <h3>401 Unauthenticated</h3>
                <pre><code>{
  "message": "Unauthenticated."
}</code></pre>
            </div>
            <div class="card">
                <h3>403 Forbidden</h3>
                <pre><code>{
  "message": "Forbidden."
}</code></pre>
            </div>
            <div class="card">
                <h3>409 Conflict</h3>
                <pre><code>{
  "message": "Super admin already exists."
}</code></pre>
            </div>
            <div class="card">
                <h3>422 Validation Error</h3>
                <pre><code>{
  "message": "The email field is required.",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}</code></pre>
            </div>
        </div>
        <p class="note">All application IDs are UUIDs. Domain records use soft deletes, so deleted rows keep their IDs and receive a <code>deleted_at</code> timestamp.</p>
    </section>
</main>
</body>
</html>
