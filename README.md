# MTG Tooltip for Joomla

A content plugin that shows a Magic: The Gathering card image when you hover over a card line such as `1x Sol Ring`. Images come from the [Scryfall API](https://scryfall.com/docs/api).

## Requirements

- Joomla 5.4 or 6
- A visitor's browser with JavaScript enabled and access to `api.scryfall.com` and `cards.scryfall.io`
- No API key

## Installation

1. In the Joomla administrator, go to **System → Install → Extensions**.
2. Upload `plg_content_mtgtooltip.zip`.
3. Go to **System → Manage → Plugins**, search for **MTG Tooltip** and enable it.

## Usage

Put each card on its own line, starting with the quantity:

```text
1x Sol Ring
1x Atraxa, Praetors' Voice
4x Lightning Bolt
```

| Action         | Result             |
| -------------- | ------------------ |
| Hover or tap   | Shows the card     |
| Tab to a card  | Shows the card     |
| Esc or scroll  | Hides the card     |

## Notes

- Small typos are usually forgiven (fuzzy name search). Unknown or ambiguous names show **Card not found**.
- Set codes such as `(C21) 263` are ignored, so Scryfall's default printing is shown.
- A quantity in the middle of a sentence is not converted.
- Text inside links, `code` and `pre` blocks is left alone.
- For custom HTML modules, enable **Prepare Content** in the module's options.

## File structure

```text
mtgtooltip.xml               Plugin manifest
services/provider.php        Registers the plugin with Joomla
src/Extension/MtgTooltip.php Finds card lines and wraps them
media/js/tooltip.js          Hover, tap and keyboard behaviour
media/css/tooltip.css        Tooltip styling
```

## Troubleshooting

| Problem               | Check                                                        |
| --------------------- | ------------------------------------------------------------ |
| No dotted underline   | Plugin is enabled and the line starts with a quantity and `x` |
| Underline, no image   | Browser console for blocked requests (Content Security Policy) |
| Card not found        | Spelling of the card name                                    |
| Old script or styling | Clear the Joomla and browser caches                          |

## Credits

Card data and images are provided by Scryfall. This project is unofficial Fan Content and is not endorsed by Wizards of the Coast or Scryfall. Magic: The Gathering is property of Wizards of the Coast.
