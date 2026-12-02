<?php

declare(strict_types=1);

namespace IconifySet;

/**
 * @see https://icon-sets.iconify.design/wordpress/
 * @see https://icones.js.org/collection/wordpress
 */
enum Wordpress: string
{
    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:accordion */
    case Accordion = 'wordpress:accordion';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:accordion-heading */
    case AccordionHeading = 'wordpress:accordion-heading';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:accordion-item */
    case AccordionItem = 'wordpress:accordion-item';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:add-card */
    case AddCard = 'wordpress:add-card';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:add-submenu */
    case AddSubmenu = 'wordpress:add-submenu';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:add-template */
    case AddTemplate = 'wordpress:add-template';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:align-center */
    case AlignCenter = 'wordpress:align-center';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:align-justify */
    case AlignJustify = 'wordpress:align-justify';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:align-left */
    case AlignLeft = 'wordpress:align-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:align-none */
    case AlignNone = 'wordpress:align-none';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:align-right */
    case AlignRight = 'wordpress:align-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:archive */
    case Archive = 'wordpress:archive';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-down */
    case ArrowDown = 'wordpress:arrow-down';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-down-left */
    case ArrowDownLeft = 'wordpress:arrow-down-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-down-right */
    case ArrowDownRight = 'wordpress:arrow-down-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-left */
    case ArrowLeft = 'wordpress:arrow-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-right */
    case ArrowRight = 'wordpress:arrow-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-up */
    case ArrowUp = 'wordpress:arrow-up';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-up-left */
    case ArrowUpLeft = 'wordpress:arrow-up-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:arrow-up-right */
    case ArrowUpRight = 'wordpress:arrow-up-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:aspect-ratio */
    case AspectRatio = 'wordpress:aspect-ratio';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:asterisk */
    case Asterisk = 'wordpress:asterisk';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:at-symbol */
    case AtSymbol = 'wordpress:at-symbol';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:audio */
    case Audio = 'wordpress:audio';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:background */
    case Background = 'wordpress:background';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:backup */
    case Backup = 'wordpress:backup';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:bell */
    case Bell = 'wordpress:bell';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:bell-unread
     */
    case BellUnread = 'wordpress:bell-unread';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:block-default */
    case BlockDefault = 'wordpress:block-default';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:block-meta */
    case BlockMeta = 'wordpress:block-meta';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:block-table */
    case BlockTable = 'wordpress:block-table';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:border */
    case Border = 'wordpress:border';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:box */
    case Box = 'wordpress:box';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:breadcrumbs */
    case Breadcrumbs = 'wordpress:breadcrumbs';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:brush */
    case Brush = 'wordpress:brush';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:bug */
    case Bug = 'wordpress:bug';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:button */
    case Button = 'wordpress:button';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:buttons */
    case Buttons = 'wordpress:buttons';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:calendar */
    case Calendar = 'wordpress:calendar';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:cancel-circle-filled
     */
    case CancelCircleFilled = 'wordpress:cancel-circle-filled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:caption */
    case Caption = 'wordpress:caption';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:capture-photo */
    case CapturePhoto = 'wordpress:capture-photo';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:capture-video */
    case CaptureVideo = 'wordpress:capture-video';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cart */
    case Cart = 'wordpress:cart';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:category */
    case Category = 'wordpress:category';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:caution */
    case Caution = 'wordpress:caution';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:caution-filled
     */
    case CautionFilled = 'wordpress:caution-filled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chart-bar */
    case ChartBar = 'wordpress:chart-bar';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:check */
    case Check = 'wordpress:check';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-down */
    case ChevronDown = 'wordpress:chevron-down';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-down-small */
    case ChevronDownSmall = 'wordpress:chevron-down-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-left */
    case ChevronLeft = 'wordpress:chevron-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-left-small */
    case ChevronLeftSmall = 'wordpress:chevron-left-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-right */
    case ChevronRight = 'wordpress:chevron-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-right-small */
    case ChevronRightSmall = 'wordpress:chevron-right-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-up */
    case ChevronUp = 'wordpress:chevron-up';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-up-down */
    case ChevronUpDown = 'wordpress:chevron-up-down';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:chevron-up-small */
    case ChevronUpSmall = 'wordpress:chevron-up-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:classic */
    case Classic = 'wordpress:classic';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:close */
    case Close = 'wordpress:close';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:close-small */
    case CloseSmall = 'wordpress:close-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cloud */
    case Cloud = 'wordpress:cloud';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cloud-download */
    case CloudDownload = 'wordpress:cloud-download';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cloud-upload */
    case CloudUpload = 'wordpress:cloud-upload';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:code */
    case Code = 'wordpress:code';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cog */
    case Cog = 'wordpress:cog';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:color */
    case Color = 'wordpress:color';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:column */
    case Column = 'wordpress:column';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:columns */
    case Columns = 'wordpress:columns';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment */
    case Comment = 'wordpress:comment';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment-author-avatar */
    case CommentAuthorAvatar = 'wordpress:comment-author-avatar';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment-author-name */
    case CommentAuthorName = 'wordpress:comment-author-name';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment-content */
    case CommentContent = 'wordpress:comment-content';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment-edit-link */
    case CommentEditLink = 'wordpress:comment-edit-link';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:comment-reply-link */
    case CommentReplyLink = 'wordpress:comment-reply-link';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:connection */
    case Connection = 'wordpress:connection';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:contents */
    case Contents = 'wordpress:contents';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:copy */
    case Copy = 'wordpress:copy';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:copy-small
     */
    case CopySmall = 'wordpress:copy-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:corner-all */
    case CornerAll = 'wordpress:corner-all';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:corner-bottom-left */
    case CornerBottomLeft = 'wordpress:corner-bottom-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:corner-bottom-right */
    case CornerBottomRight = 'wordpress:corner-bottom-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:corner-top-left */
    case CornerTopLeft = 'wordpress:corner-top-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:corner-top-right */
    case CornerTopRight = 'wordpress:corner-top-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:cover */
    case Cover = 'wordpress:cover';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:create */
    case Create = 'wordpress:create';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:crop */
    case Crop = 'wordpress:crop';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:currency-dollar */
    case CurrencyDollar = 'wordpress:currency-dollar';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:currency-euro */
    case CurrencyEuro = 'wordpress:currency-euro';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:currency-pound */
    case CurrencyPound = 'wordpress:currency-pound';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:custom-link */
    case CustomLink = 'wordpress:custom-link';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:custom-post-type */
    case CustomPostType = 'wordpress:custom-post-type';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:dashboard */
    case Dashboard = 'wordpress:dashboard';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:database */
    case Database = 'wordpress:database';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:desktop */
    case Desktop = 'wordpress:desktop';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:details */
    case Details = 'wordpress:details';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:download */
    case Download = 'wordpress:download';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:drafts */
    case Drafts = 'wordpress:drafts';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:drag-handle */
    case DragHandle = 'wordpress:drag-handle';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:drawer-left */
    case DrawerLeft = 'wordpress:drawer-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:drawer-right */
    case DrawerRight = 'wordpress:drawer-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:envelope */
    case Envelope = 'wordpress:envelope';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:error */
    case Error = 'wordpress:error';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:external */
    case External = 'wordpress:external';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:file */
    case File = 'wordpress:file';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:filter */
    case Filter = 'wordpress:filter';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:flip-horizontal */
    case FlipHorizontal = 'wordpress:flip-horizontal';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:flip-vertical */
    case FlipVertical = 'wordpress:flip-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:folder */
    case Folder = 'wordpress:folder';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:footer */
    case Footer = 'wordpress:footer';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:form-input */
    case FormInput = 'wordpress:form-input';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:form-select */
    case FormSelect = 'wordpress:form-select';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-bold */
    case FormatBold = 'wordpress:format-bold';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-capitalize */
    case FormatCapitalize = 'wordpress:format-capitalize';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-indent */
    case FormatIndent = 'wordpress:format-indent';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-indent-rtl */
    case FormatIndentRtl = 'wordpress:format-indent-rtl';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-italic */
    case FormatItalic = 'wordpress:format-italic';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-list-bullets */
    case FormatListBullets = 'wordpress:format-list-bullets';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-list-bullets-rtl */
    case FormatListBulletsRtl = 'wordpress:format-list-bullets-rtl';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-list-numbered */
    case FormatListNumbered = 'wordpress:format-list-numbered';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-list-numbered-rtl */
    case FormatListNumberedRtl = 'wordpress:format-list-numbered-rtl';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-lowercase */
    case FormatLowercase = 'wordpress:format-lowercase';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-ltr */
    case FormatLtr = 'wordpress:format-ltr';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-outdent */
    case FormatOutdent = 'wordpress:format-outdent';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-outdent-rtl */
    case FormatOutdentRtl = 'wordpress:format-outdent-rtl';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-rtl */
    case FormatRtl = 'wordpress:format-rtl';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-strikethrough */
    case FormatStrikethrough = 'wordpress:format-strikethrough';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-underline */
    case FormatUnderline = 'wordpress:format-underline';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:format-uppercase */
    case FormatUppercase = 'wordpress:format-uppercase';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:full-height */
    case FullHeight = 'wordpress:full-height';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:fullscreen */
    case Fullscreen = 'wordpress:fullscreen';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:fullscreen-exit */
    case FullscreenExit = 'wordpress:fullscreen-exit';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:funnel */
    case Funnel = 'wordpress:funnel';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:gallery */
    case Gallery = 'wordpress:gallery';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:gift */
    case Gift = 'wordpress:gift';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:globe */
    case Globe = 'wordpress:globe';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:grid */
    case Grid = 'wordpress:grid';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:group */
    case Group = 'wordpress:group';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:handle */
    case Handle = 'wordpress:handle';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:header */
    case Header = 'wordpress:header';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading */
    case Heading = 'wordpress:heading';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-1 */
    case HeadingLevel_1 = 'wordpress:heading-level-1';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-2 */
    case HeadingLevel_2 = 'wordpress:heading-level-2';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-3 */
    case HeadingLevel_3 = 'wordpress:heading-level-3';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-4 */
    case HeadingLevel_4 = 'wordpress:heading-level-4';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-5 */
    case HeadingLevel_5 = 'wordpress:heading-level-5';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:heading-level-6 */
    case HeadingLevel_6 = 'wordpress:heading-level-6';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:help */
    case Help = 'wordpress:help';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:help-filled
     */
    case HelpFilled = 'wordpress:help-filled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:home */
    case Home = 'wordpress:home';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:home-button */
    case HomeButton = 'wordpress:home-button';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:html */
    case Html = 'wordpress:html';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:image */
    case Image = 'wordpress:image';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:inbox */
    case Inbox = 'wordpress:inbox';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:info */
    case Info = 'wordpress:info';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:inline-image */
    case InlineImage = 'wordpress:inline-image';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:insert-after
     */
    case InsertAfter = 'wordpress:insert-after';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:insert-before
     */
    case InsertBefore = 'wordpress:insert-before';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:institution */
    case Institution = 'wordpress:institution';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-bottom */
    case JustifyBottom = 'wordpress:justify-bottom';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-center */
    case JustifyCenter = 'wordpress:justify-center';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-center-vertical */
    case JustifyCenterVertical = 'wordpress:justify-center-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-left */
    case JustifyLeft = 'wordpress:justify-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-right */
    case JustifyRight = 'wordpress:justify-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-space-around */
    case JustifySpaceAround = 'wordpress:justify-space-around';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-space-between */
    case JustifySpaceBetween = 'wordpress:justify-space-between';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-space-between-vertical */
    case JustifySpaceBetweenVertical = 'wordpress:justify-space-between-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-space-evenly */
    case JustifySpaceEvenly = 'wordpress:justify-space-evenly';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-stretch */
    case JustifyStretch = 'wordpress:justify-stretch';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-stretch-vertical */
    case JustifyStretchVertical = 'wordpress:justify-stretch-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:justify-top */
    case JustifyTop = 'wordpress:justify-top';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:key */
    case Key = 'wordpress:key';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:keyboard */
    case Keyboard = 'wordpress:keyboard';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:keyboard-close */
    case KeyboardClose = 'wordpress:keyboard-close';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:keyboard-return */
    case KeyboardReturn = 'wordpress:keyboard-return';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:language */
    case Language = 'wordpress:language';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:layout */
    case Layout = 'wordpress:layout';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:level-up */
    case LevelUp = 'wordpress:level-up';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:lifesaver */
    case Lifesaver = 'wordpress:lifesaver';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:line-dashed */
    case LineDashed = 'wordpress:line-dashed';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:line-dotted */
    case LineDotted = 'wordpress:line-dotted';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:line-solid */
    case LineSolid = 'wordpress:line-solid';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:link */
    case Link = 'wordpress:link';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:link-off */
    case LinkOff = 'wordpress:link-off';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:list */
    case List = 'wordpress:list';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:list-item */
    case ListItem = 'wordpress:list-item';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:list-view */
    case ListView = 'wordpress:list-view';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:lock */
    case Lock = 'wordpress:lock';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:lock-outline */
    case LockOutline = 'wordpress:lock-outline';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:lock-small
     */
    case LockSmall = 'wordpress:lock-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:login */
    case Login = 'wordpress:login';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:loop */
    case Loop = 'wordpress:loop';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:map-marker */
    case MapMarker = 'wordpress:map-marker';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:math */
    case Math = 'wordpress:math';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:media */
    case Media = 'wordpress:media';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:media-and-text */
    case MediaAndText = 'wordpress:media-and-text';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:megaphone */
    case Megaphone = 'wordpress:megaphone';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:menu */
    case Menu = 'wordpress:menu';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:mobile */
    case Mobile = 'wordpress:mobile';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:more */
    case More = 'wordpress:more';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:more-horizontal */
    case MoreHorizontal = 'wordpress:more-horizontal';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:more-vertical */
    case MoreVertical = 'wordpress:more-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:move-to */
    case MoveTo = 'wordpress:move-to';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:navigation */
    case Navigation = 'wordpress:navigation';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:navigation-overlay */
    case NavigationOverlay = 'wordpress:navigation-overlay';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:next */
    case Next = 'wordpress:next';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:not-allowed */
    case NotAllowed = 'wordpress:not-allowed';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:not-found */
    case NotFound = 'wordpress:not-found';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:offline
     */
    case Offline = 'wordpress:offline';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:overlay-text */
    case OverlayText = 'wordpress:overlay-text';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:page */
    case Page = 'wordpress:page';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:page-break */
    case PageBreak = 'wordpress:page-break';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pages */
    case Pages = 'wordpress:pages';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:paragraph */
    case Paragraph = 'wordpress:paragraph';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pause */
    case Pause = 'wordpress:pause';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:payment */
    case Payment = 'wordpress:payment';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pencil */
    case Pencil = 'wordpress:pencil';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pending */
    case Pending = 'wordpress:pending';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:people */
    case People = 'wordpress:people';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:percent */
    case Percent = 'wordpress:percent';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pin */
    case Pin = 'wordpress:pin';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:pin-small
     */
    case PinSmall = 'wordpress:pin-small';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:play */
    case Play = 'wordpress:play';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:playlist */
    case Playlist = 'wordpress:playlist';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:playlist-track */
    case PlaylistTrack = 'wordpress:playlist-track';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:plugins */
    case Plugins = 'wordpress:plugins';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:plus */
    case Plus = 'wordpress:plus';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:plus-circle */
    case PlusCircle = 'wordpress:plus-circle';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:plus-circle-filled
     */
    case PlusCircleFilled = 'wordpress:plus-circle-filled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:position-center */
    case PositionCenter = 'wordpress:position-center';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:position-left */
    case PositionLeft = 'wordpress:position-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:position-right */
    case PositionRight = 'wordpress:position-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post */
    case Post = 'wordpress:post';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-author */
    case PostAuthor = 'wordpress:post-author';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-categories */
    case PostCategories = 'wordpress:post-categories';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-comments */
    case PostComments = 'wordpress:post-comments';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-comments-count */
    case PostCommentsCount = 'wordpress:post-comments-count';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-comments-form */
    case PostCommentsForm = 'wordpress:post-comments-form';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-content */
    case PostContent = 'wordpress:post-content';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-date */
    case PostDate = 'wordpress:post-date';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-excerpt */
    case PostExcerpt = 'wordpress:post-excerpt';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-featured-image */
    case PostFeaturedImage = 'wordpress:post-featured-image';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-list */
    case PostList = 'wordpress:post-list';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:post-terms */
    case PostTerms = 'wordpress:post-terms';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:preformatted */
    case Preformatted = 'wordpress:preformatted';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:previous */
    case Previous = 'wordpress:previous';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:published */
    case Published = 'wordpress:published';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pull-left */
    case PullLeft = 'wordpress:pull-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pull-right */
    case PullRight = 'wordpress:pull-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:pullquote */
    case Pullquote = 'wordpress:pullquote';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:query-pagination */
    case QueryPagination = 'wordpress:query-pagination';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:query-pagination-next */
    case QueryPaginationNext = 'wordpress:query-pagination-next';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:query-pagination-numbers */
    case QueryPaginationNumbers = 'wordpress:query-pagination-numbers';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:query-pagination-previous */
    case QueryPaginationPrevious = 'wordpress:query-pagination-previous';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:quote */
    case Quote = 'wordpress:quote';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:reaction */
    case Reaction = 'wordpress:reaction';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:receipt */
    case Receipt = 'wordpress:receipt';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:redo */
    case Redo = 'wordpress:redo';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:remove-bug */
    case RemoveBug = 'wordpress:remove-bug';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:remove-submenu */
    case RemoveSubmenu = 'wordpress:remove-submenu';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:repeat */
    case Repeat = 'wordpress:repeat';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:repeat-all */
    case RepeatAll = 'wordpress:repeat-all';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:replace */
    case Replace = 'wordpress:replace';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:replay */
    case Replay = 'wordpress:replay';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:reset */
    case Reset = 'wordpress:reset';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:resize-corner-n-e */
    case ResizeCornerNE = 'wordpress:resize-corner-n-e';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:resize-corner-ne */
    case ResizeCornerNe = 'wordpress:resize-corner-ne';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:reusable-block */
    case ReusableBlock = 'wordpress:reusable-block';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:rotate-left */
    case RotateLeft = 'wordpress:rotate-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:rotate-right */
    case RotateRight = 'wordpress:rotate-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:row */
    case Row = 'wordpress:row';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:rss */
    case Rss = 'wordpress:rss';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:scheduled */
    case Scheduled = 'wordpress:scheduled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:search */
    case Search = 'wordpress:search';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:seen */
    case Seen = 'wordpress:seen';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:send */
    case Send = 'wordpress:send';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:separator */
    case Separator = 'wordpress:separator';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:settings */
    case Settings = 'wordpress:settings';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:shadow */
    case Shadow = 'wordpress:shadow';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:share */
    case Share = 'wordpress:share';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:shield */
    case Shield = 'wordpress:shield';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:shipping */
    case Shipping = 'wordpress:shipping';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:shortcode */
    case Shortcode = 'wordpress:shortcode';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:shuffle */
    case Shuffle = 'wordpress:shuffle';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sidebar */
    case Sidebar = 'wordpress:sidebar';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-all */
    case SidesAll = 'wordpress:sides-all';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-axial */
    case SidesAxial = 'wordpress:sides-axial';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-bottom */
    case SidesBottom = 'wordpress:sides-bottom';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-horizontal */
    case SidesHorizontal = 'wordpress:sides-horizontal';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-left */
    case SidesLeft = 'wordpress:sides-left';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-right */
    case SidesRight = 'wordpress:sides-right';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-top */
    case SidesTop = 'wordpress:sides-top';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sides-vertical */
    case SidesVertical = 'wordpress:sides-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:site-logo */
    case SiteLogo = 'wordpress:site-logo';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:sites */
    case Sites = 'wordpress:sites';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:skip-back */
    case SkipBack = 'wordpress:skip-back';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:skip-forward */
    case SkipForward = 'wordpress:skip-forward';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:square */
    case Square = 'wordpress:square';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:stack */
    case Stack = 'wordpress:stack';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:star-empty */
    case StarEmpty = 'wordpress:star-empty';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:star-filled */
    case StarFilled = 'wordpress:star-filled';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:star-half */
    case StarHalf = 'wordpress:star-half';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:store */
    case Store = 'wordpress:store';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:stretch-full-width */
    case StretchFullWidth = 'wordpress:stretch-full-width';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:stretch-wide */
    case StretchWide = 'wordpress:stretch-wide';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:styles */
    case Styles = 'wordpress:styles';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:subscript */
    case Subscript = 'wordpress:subscript';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:superscript */
    case Superscript = 'wordpress:superscript';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:swatch */
    case Swatch = 'wordpress:swatch';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:symbol */
    case Symbol = 'wordpress:symbol';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:symbol-filled */
    case SymbolFilled = 'wordpress:symbol-filled';

    /**
     * @deprecated Iconify removed this icon from the set but still serves it.
     * @see https://icones.js.org/collection/wordpress?icon=wordpress:tab
     */
    case Tab = 'wordpress:tab';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tab-list */
    case TabList = 'wordpress:tab-list';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tab-panel */
    case TabPanel = 'wordpress:tab-panel';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table */
    case Table = 'wordpress:table';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-column-after */
    case TableColumnAfter = 'wordpress:table-column-after';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-column-before */
    case TableColumnBefore = 'wordpress:table-column-before';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-column-delete */
    case TableColumnDelete = 'wordpress:table-column-delete';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-of-contents */
    case TableOfContents = 'wordpress:table-of-contents';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-row-after */
    case TableRowAfter = 'wordpress:table-row-after';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-row-before */
    case TableRowBefore = 'wordpress:table-row-before';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:table-row-delete */
    case TableRowDelete = 'wordpress:table-row-delete';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tablet */
    case Tablet = 'wordpress:tablet';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tabs */
    case Tabs = 'wordpress:tabs';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tabs-menu */
    case TabsMenu = 'wordpress:tabs-menu';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tabs-menu-item */
    case TabsMenuItem = 'wordpress:tabs-menu-item';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tag */
    case Tag = 'wordpress:tag';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:term-count */
    case TermCount = 'wordpress:term-count';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:term-description */
    case TermDescription = 'wordpress:term-description';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:term-name */
    case TermName = 'wordpress:term-name';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:text-color */
    case TextColor = 'wordpress:text-color';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:text-horizontal */
    case TextHorizontal = 'wordpress:text-horizontal';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:text-vertical */
    case TextVertical = 'wordpress:text-vertical';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:thumbs-down */
    case ThumbsDown = 'wordpress:thumbs-down';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:thumbs-up */
    case ThumbsUp = 'wordpress:thumbs-up';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:time */
    case Time = 'wordpress:time';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:time-to-read */
    case TimeToRead = 'wordpress:time-to-read';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tip */
    case Tip = 'wordpress:tip';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:title */
    case Title = 'wordpress:title';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:tool */
    case Tool = 'wordpress:tool';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:trash */
    case Trash = 'wordpress:trash';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:trending-down */
    case TrendingDown = 'wordpress:trending-down';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:trending-up */
    case TrendingUp = 'wordpress:trending-up';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:typography */
    case Typography = 'wordpress:typography';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:undo */
    case Undo = 'wordpress:undo';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:ungroup */
    case Ungroup = 'wordpress:ungroup';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:unlock */
    case Unlock = 'wordpress:unlock';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:unseen */
    case Unseen = 'wordpress:unseen';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:update */
    case Update = 'wordpress:update';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:upload */
    case Upload = 'wordpress:upload';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:verse */
    case Verse = 'wordpress:verse';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:video */
    case Video = 'wordpress:video';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:widget */
    case Widget = 'wordpress:widget';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:word-count */
    case WordCount = 'wordpress:word-count';

    /** @see https://icones.js.org/collection/wordpress?icon=wordpress:wordpress */
    case Wordpress = 'wordpress:wordpress';
}
