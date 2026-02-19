/* To avoid CSS expressions while still supporting IE 7 and IE 6, use this script */
/* The script tag referencing this file must be placed before the ending body tag. */

/* Use conditional comments in order to target IE 7 and older:
	<!--[if lt IE 8]><!-->
	<script src="ie7/ie7.js"></script>
	<!--<![endif]-->
*/

(function() {
	function addIcon(el, entity) {
		var html = el.innerHTML;
		el.innerHTML = '<span style="font-family: \'webapp\'">' + entity + '</span>' + html;
	}
	var icons = {
		'icon-home': '&#xe902;',
		'icon-stack': '&#xe92e;',
		'icon-folder-open': '&#xe930;',
		'icon-bell': '&#xe951;',
		'icon-bubbles': '&#xe96c;',
		'icon-user': '&#xe971;',
		'icon-cogs': '&#xe995;',
		'icon-stats-bars2': '&#xe99d;',
		'icon-list': '&#xe9ba;',
		'icon-menu': '&#xe9bd;',
		'icon-notification': '&#xea08;',
		'icon-plus': '&#xea0a;',
		'icon-exit': '&#xea14;',
		'icon-share2': '&#xea82;',
		'0': 0
		},
		els = document.getElementsByTagName('*'),
		i, c, el;
	for (i = 0; ; i += 1) {
		el = els[i];
		if(!el) {
			break;
		}
		c = el.className;
		c = c.match(/icon-[^\s'"]+/);
		if (c && icons[c[0]]) {
			addIcon(el, icons[c[0]]);
		}
	}
}());
