# phpBB Multilinks  Extension

## Install

1. Download the latest release.
2. Unzip the downloaded release, and change the name of the folder to `multilinks`.
3. In the `ext` directory of your phpBB board, create a new directory named `lmdi` 
   (if it does not already exist).
4. Copy the `multilinks` folder to `/ext/lmdi/`.
5. Navigate in the ACP to `Customise -> Manage extensions`.
6. Look for `LMDI Multilinks` under the Disabled Extensions list, and click its 
  `Enable` link.
7. Settings under the Extensions tab.

## Scheduling links

Each link can have a **Show from** and a **Show until**, set in its edit form, so a seasonal or event link can be set up in advance and comes and goes on its own. The link still has to be enabled. **Repeat** chooses how the dates work:

- **Once:** between two dates. Leave a side empty for no limit on that side.
- **Every year:** between two days of the year, e.g. 1 December to 6 January.
- **Every month:** between two days of the month, e.g. the 3rd to the 9th.

Both days are included: without a time, the link appears at the start of the "Show from" day and stays until the end of the "Show until" day. With a time, it appears or leaves at that time. A window may wrap past the end of the year or month (1 December to 6 January, the 28th to the 3rd). A day a month doesn't have, such as the 31st or 29 February, means that month's last day.

The form has a timezone selector for these times. It defaults to the admin's own board timezone and can be changed, and the link keeps the timezone it was saved with. The list of links shows each link's schedule in that timezone, and marks links that are not shown yet, have ended, or are not shown right now.

## Uninstall

1. Navigate in the ACP to `Customise -> Extension Management -> Extensions`.
2. Look for `Multilinks` under the Enabled Extensions list, and click its `Disable` link.
3. To permanently uninstall, click `Delete Data` and then delete the `/ext/lmdi/multilinks` folder.

## License
[GNU General Public License v2](http://opensource.org/licenses/GPL-2.0)
