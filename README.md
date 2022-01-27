# Shatterproof Atlas Quickstart

## Local Development

Local development uses [Lando](https://docs.devwithlando.io/installation/installing.html). The installer includes a copy of Docker, but it may not be the latest version. You can choose whether to install the latest version, or keep your current version. It is strongly recommended that you allow Lando to install the version of Docker it is packaged with, as newer versions of Docker may introduce significant bugs.

1.  `git clone -b [git@git-url/project-name] && cd atlas`

2.  `cp .lando.settings.php www/sites/default/settings.php`

3.  `lando start` If all goes well, this will display important information including the url to access the site in your browser. e.g. `https://atlas.lndo.site` (note that it may additionally display a port you will need to include if you have anything else not using Lando running on port 80)

4.  Run `lando drush sa` to view the drush aliases for this project.

5.  Sync the database from one of the servers (in the form of `@atlas.[env]`). For example, to copy from the `prod` server to your local, run `lando drush sql-sync @atlas.prod @self`

6.  Copy the files from one of the servers. For example, to copy from the `prod` server, run `lando drush rsync @atlas.prod:%files @self:%files`

7.  Install theme dependencies: `lando install`

8.  Build the theme: `lando build`

9.  `lando drush updatedb && lando drush cc all`

10.  View site at [https://atlas.lndo.site](#)

## Development Workflow

Our convention is to **never** move data upstream in order to protect the integrity of the production database. As Drupal is data-intensive, this leaves us in a position where a certain amount of work is a bit redundant. What follows is an outline of how developers are expected to work when installing and configuring new modules or adding/editing content:

1.  Install modules in your Lando environment and test to ensure it does not break anything.

2.  Commit the module code to Git and push.

3.  Deploy new module code to the appropriate upstream (could be staging or production or both depending on any given moment) environment.

4.  Configure and customize the module upstream.

5.  Sync your Lando environment (see below).

## Syncing Lando with an Upstream Environment

To support the development workflow, developers can refresh their local (Lando) environment with upstream data at any time. This process will sync the database, the `files/` directory and any other key data points. Prior to running this, developer should [set up an Acquia API key](https://docs.acquia.com/cloud-platform/develop/api/auth/). To sync run the following commands, where `atlas.[env]` was obtained via `lando drush sa`:

*   Database: `lando drush sql-sync -y @atlas.[env] @self`

*   Files: `lando drush rsync -y @atlas.[env]:%files @self:%files`

## Front-end Tooling

This project does not use any specialized front-end tooling.

## Shutting Down Lando

### lando stop

When you're finished working on the project for the time being, you can power off (or even delete) the virtual machine entirely. To power down the virtual machine, type `lando stop` in your terminal. This keeps your virtual machine state saved. You may have noticed that it took a long time to install Node.js. If you `lando stop`, for most projects, you won't have to wait for the full build process the next time you bring it up via `lando start`. In other words, the server will load up faster.

### lando poweroff

In the event you need to stop all of your lando projects simultaneously (for instance to free up Docker resources before restarting an individual project) you can run lando poweroff. This will stop all running containers across any projects you may have had running. You can then run lando start in any individual projects you would like to run. This is particularly useful in situations where a command (for example lando composer runs out of resources due to other projects running in Docker. Note that the resources settings in the Docker preferences are for all active containers combined, as as opposed to per container.

### lando destroy

If you want or need to completely delete the virtual machine for any reason, type `lando destroy`. The next time you bring it up, it will be completely provisioned just like it was the first time so there's no real harm except that it will take just a little longer to come back up. This will not affect your local codebase or files sync, but **it will completely erase your local database**. You will have to run the database sync described above after a `lando destroy` and `lando start`.