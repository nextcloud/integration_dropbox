<!--
  - SPDX-FileCopyrightText: 2020 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Dropbox integration into Nextcloud

[![REUSE status](https://api.reuse.software/badge/github.com/nextcloud/integration_dropbox)](https://api.reuse.software/info/github.com/nextcloud/integration_dropbox)

🧊 Dropbox integration allows you to automatically import your Dropbox files into Nextcloud.

## 🔧 Configuration

### User settings

The account configuration and data migration happens in the "Data migration" user settings section.

### Admin settings

There also is a "Connected accounts" **admin** settings section to set your OAuth application ID and secret to let Nextcloud users authenticate to Dropbox.

## Audit log

With the `admin_audit` app enabled, the following actions are written to the audit log. Tokens and secrets are never logged.

| Operation | Logged when |
| --- | --- |
| `integration_dropbox.account.connected` | A user connected their Dropbox account. |
| `integration_dropbox.account.disconnected` | A user disconnected their Dropbox account. |
| `integration_dropbox.admin_config.updated` | An admin changed the Dropbox client ID or client secret. Only the names of the changed settings are logged. |
| `integration_dropbox.import.started` | A user started importing their Dropbox files. The imported files themselves are logged by the file audit entries. |
