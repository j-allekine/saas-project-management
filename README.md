# Project Management SaaS

A learning-focused SaaS application for collaborating on Tasks inside shared Workspaces. The repository pairs a Laravel JSON API with a separate Next.js frontend.

## Structure

```text
backend/    Laravel 13 API
frontend/   Next.js frontend
docs/adr/   Durable architectural decisions
.scratch/   Active feature specifications and tickets
```

## Requirements

- PHP 8.4
- Composer
- Node.js and npm

## Setup

### Backend

```powershell
Set-Location backend
composer run setup
```

Set `FRONTEND_URL` in `backend/.env` to the frontend origin, typically `http://localhost:3000`.

### Frontend

```powershell
Set-Location frontend
npm install
```

Create `frontend/.env.local` with the Laravel API origin:

```dotenv
NEXT_PUBLIC_BACKEND_URL=http://localhost:8000
```

## Development

Run each application in a separate terminal:

```powershell
Set-Location backend
composer run dev
```

```powershell
Set-Location frontend
npm run dev
```

## Verification

Backend:

```powershell
Set-Location backend
php artisan test --compact
vendor/bin/pint --format agent
```

Frontend:

```powershell
Set-Location frontend
npm run lint
npm run build
```

## Project Context

- [Domain language](CONTEXT.md)
- [Architecture decisions](docs/adr/)
- [MVP scope](docs/MVP.md)
- [Architecture overview](docs/architecture/OVERVIEW.md)
- [Domain language](CONTEXT.md)
- [Architecture decisions](docs/adr/)
