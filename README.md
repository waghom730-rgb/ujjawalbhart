# ujjawalbhart

The Ujjval Bharat online shop: OpenCart 3.0.3.3 with the Journal 3 theme.

- `public/` is the website, `storage/` its libraries, `image-seed/` the shop's pictures.
- `docker/` holds the server settings. Passwords and the web address come from the environment.

## Running on Coolify

1. New resource from this repository, build pack **Docker Compose**, file `/docker-compose.yml`.
2. Give the `app` service its web address (https). Set `SITE_URL` to the same address.
3. Deploy, then import the shop's database into the `db` service once. The database is not in this repository, because it holds customer details.

Pictures, uploads and the database are kept on volumes and survive a new deployment. Extensions installed from the admin panel do not: add their files here.
