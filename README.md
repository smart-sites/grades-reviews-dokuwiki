# Grades.com Reviews for DokuWiki

Show your Google reviews and reviews from other sites on your DokuWiki site with a Grades.com review widget, added
with a short piece of wiki syntax. Reviews update on their own, so new reviews appear without editing your pages.

![Grades.com review carousel widget: Google review cards with star ratings and a 4.1 average from 260 reviews](https://raw.githubusercontent.com/smart-sites/grades-reviews-dokuwiki/main/assets/screenshot.png)

## Layouts

Choose the design in Grades.com; the plugin shows whichever one you pick:

- Rating badge
- Review button
- Carousel
- Grid
- List with replies
- Spotlight quote
- Floating badge

See them all at [grades.com/widgets](https://www.grades.com/widgets).

## Requirements

- DokuWiki 2020-07-29 "Hogfather" or newer
- A Grades.com plan with Review Widgets (Starter and up)

## Installation

In the Extension Manager, choose "Manual Install" and give the download URL of the latest release:

```
https://github.com/smart-sites/grades-reviews-dokuwiki/archive/refs/tags/1.0.0.zip
```

Or unzip the release into `lib/plugins/gradesreviews`.

## Setup

1. In Grades.com, open [Review Widgets](https://my.grades.com/review-widgets), choose a design and copy its code.
2. In Admin > Configuration Settings, find the Gradesreviews section. From the code, enter the layout
   (`data-grades-widget`, such as `carousel`) and the widget key (`data-key`). Or paste the whole code into the third
   setting.
3. Add `{{grades>}}` to any wiki page.

## Syntax

```
{{grades>}}
{{grades>grid}}
{{grades>carousel key=YOUR_WIDGET_KEY}}
{{grades>carousel key=YOUR_WIDGET_KEY theme=dark}}
```

`{{grades>}}` shows the default widget. The first word is the layout; without a `key` the configured key is used. Any
other setting in the embed code can be given as `name=value`, without the `data-` prefix.

## Tests

```
php tests/WidgetCodeTest.php
DOKUWIKI_ROOT=/path/to/dokuwiki php tests/PluginTest.php
```

`PluginTest.php` runs the syntax plugin on the DokuWiki plugin classes.

## Privacy and security

Only the widget's settings (the `data-*` attributes of the widget element) are used from pasted code. Scripts, styles
and any other markup in the pasted code are never printed, and every value is escaped.

The page loads the Grades.com loader (`https://app.grades.com/embed/widget.js`), and the visitor's browser loads the
widget from app.grades.com. The loader sets no cookies.

No API key is needed. The key in the widget code is a publishable key that only reads public reviews.

## Support

- Integrations: [grades.com/integrations](https://www.grades.com/integrations)
- Help: support@grades.com
- Bugs: [GitHub issues](https://github.com/smart-sites/grades-reviews-dokuwiki/issues)

## License

MIT; see `LICENSE`. The widget loaded from app.grades.com is part of the Grades.com service and is covered by the
[Grades.com Terms](https://www.grades.com/terms), not by this license.
