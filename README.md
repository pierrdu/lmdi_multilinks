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

Each link can have an optional **Show from** and **Show until** date and time, set in its edit form. The link is only shown in the navbar between those times, so a seasonal or event link can be set up in advance and comes down on its own. Each is a date with an optional time: leave the time empty for midnight, or both empty for no limit on that side. The link still has to be enabled.

The form has a timezone selector for those times. It defaults to the admin's own board timezone and can be changed, and the link keeps the timezone it was saved with. The list of links shows each link's window in that timezone, and marks links that are not shown yet or have ended.

## Uninstall

1. Navigate in the ACP to `Customise -> Extension Management -> Extensions`.
2. Look for `Multilinks` under the Enabled Extensions list, and click its `Disable` link.
3. To permanently uninstall, click `Delete Data` and then delete the `/ext/lmdi/multilinks` folder.

## License
[GNU General Public License v2](http://opensource.org/licenses/GPL-2.0)
