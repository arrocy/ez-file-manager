# EZ File Manager

EZ File Manager adds the file management interface to Arrocy EZ Dashboard.

## Requirement

Install and configure [Arrocy EZ Dashboard](https://github.com/arrocy/ez-dashboard) first. This plugin is an extension of the dashboard and cannot be installed by itself.

## Installation

No need to clone this repository. Install the plugin with Composer.

Run these commands from the EZ Dashboard project root. Add the GitHub repository before requiring the package:

```sh
composer config repositories.ez-file-manager vcs https://github.com/arrocy/ez-file-manager
composer require arrocy/ez-file-manager:dev-main
```

After installation, open **File Manager** from the dashboard workspace menu.
