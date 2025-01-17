# Features

1. Pull branch `develop` inside the `wp-content/themes/`.
    1.1 First run - `yarn install`.
    1.2 Create a build first other wise the watcher will fail with - `yarn build`
    1.3 For local dev use - `yarn watch`
    1.4 For prod build use - `yarn build`
    1.5 Use standard yarn commands for installing or removing package
2. The directory `plugin` has a custom pluging called `plugin-dependency-manager` which needs to be moved to the `wp-content/plguins` directory and manages the dependencies of the wordpress plugins for the particular project

### Dev env specs

node - 20.17.0
yarn - 1.22.19
php - 8.2.0
mysql - 5.7.39
