(function (customize, homeLayout) {
	'use strict';

	if (!customize) {
		return;
	}

	var pageBlocksSettingName = window.PT_HOME_LAYOUT && window.PT_HOME_LAYOUT.pageBlocksSetting;
	var pageBlocksSetting = null;
	var pageElementSettingName = window.PT_HOME_LAYOUT && window.PT_HOME_LAYOUT.pageElementSetting;
	var pageElementSetting = null;
	var pageId = Number(window.PT_HOME_LAYOUT && window.PT_HOME_LAYOUT.pageId) || 0;
	var pageCustomBlocks = null;
	var pageCustomBlocksListenerBound = false;
	var editMode = false;
	var hoveredElement = null;

	var getCustomBlocks = function () {
		var blocks = [];
		if (!pageBlocksSetting || (window.PT_HOME_LAYOUT && window.PT_HOME_LAYOUT.isFrontPage)) {
			blocks = customize('pt_home_custom_blocks').get() || [];
		}
		if (pageBlocksSetting) {
			blocks = blocks.concat(pageCustomBlocks !== null ? pageCustomBlocks : (pageBlocksSetting.get() || []));
		}
		return blocks;
	};

	var applyLayout = function () {
		homeLayout.apply({
			sections: customize('pt_home_section_order').get(),
			items: customize('pt_home_item_order').get(),
			blocks: getCustomBlocks(),
			hiddenSections: customize('pt_home_hidden_sections').get(),
			pages: customize('pt_home_custom_pages').get(),
			pageElementEdits: pageElementSetting ? pageElementSetting.get() : (window.PT_HOME_LAYOUT && window.PT_HOME_LAYOUT.pageElementEdits)
		});
	};

	customize('pt_home_section_order', function (setting) {
		setting.bind(applyLayout);
	});

	customize('pt_home_item_order', function (setting) {
		setting.bind(applyLayout);
	});

	customize('pt_home_custom_blocks', function (setting) {
		setting.bind(applyLayout);
	});

	if (pageBlocksSettingName) {
		customize(pageBlocksSettingName, function (setting) {
			pageBlocksSetting = setting;
			setting.bind(applyLayout);
		});
	}

	if (pageElementSettingName) {
		customize(pageElementSettingName, function (setting) {
			pageElementSetting = setting;
			setting.bind(applyLayout);
		});
	}

	var bindPageCustomBlocksUpdate = function () {
		if (!customize.preview || pageCustomBlocksListenerBound) {
			return;
		}
		pageCustomBlocksListenerBound = true;
		customize.preview.bind('pt-page-custom-blocks-updated', function (data) {
			if (!data || Number(data.pageId) !== pageId || !Array.isArray(data.blocks)) {
				return;
			}
			pageCustomBlocks = data.blocks;
			applyLayout();
		});
	};

	bindPageCustomBlocksUpdate();
	customize.bind('preview-ready', bindPageCustomBlocksUpdate);

	customize('pt_home_hidden_sections', function (setting) {
		setting.bind(applyLayout);
	});

	customize('pt_home_custom_pages', function (setting) {
		setting.bind(applyLayout);
	});

	var initializePageElementEditor = function () {
		if (!homeLayout || !customize.preview || !pageId || window.PTPageElementEditorInitialized) {
			return;
		}

		window.PTPageElementEditorInitialized = true;
		var customizePreview = customize.preview;
		var style = document.createElement('style');
		style.textContent = 'body.pt-page-element-editing header [data-pt-page-element],body.pt-page-element-editing main [data-pt-page-element],body.pt-page-element-editing footer [data-pt-page-element],body.pt-page-element-editing [role="contentinfo"] [data-pt-page-element]{cursor:crosshair!important}body.pt-page-element-editing [data-pt-page-edit-hover]{outline:2px solid #2271b1!important;outline-offset:2px!important}';
		document.head.appendChild(style);

		var setEditMode = function (enabled) {
			editMode = !!enabled;
			document.body.classList.toggle('pt-page-element-editing', editMode);
			if (hoveredElement) {
				hoveredElement.removeAttribute('data-pt-page-edit-hover');
				hoveredElement = null;
			}
		};

		var targetElement = function (target) {
			if (!target || !target.closest) {
				return null;
			}
			if (target.closest('[data-home-custom-block]')) {
				return null;
			}
			var element = target.closest('[data-pt-page-element]');
			return element && element.closest('header,main,footer,[role="contentinfo"]') ? element : null;
		};

		var describeElement = function (element) {
			var id = element.getAttribute('data-pt-page-element');
			var parent = element.parentElement;
			var siblings = parent ? Array.prototype.filter.call(parent.children, function (child) {
				return child.hasAttribute('data-pt-page-element');
			}).map(function (child) {
				return child.getAttribute('data-pt-page-element');
			}) : [];
			var parentId = parent && parent.getAttribute('data-pt-page-element');
			var textNodes = homeLayout.getPageElementText(id);
			var text = textNodes.map(function (item) { return item.value; }).join(' ').trim();
			var computed = window.getComputedStyle(element);
			var asHex = function (color) {
				var match = color.match(/^rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
				if (!match) {
					return '';
				}
				return '#' + [match[1], match[2], match[3]].map(function (part) {
					return ('0' + Number(part).toString(16)).slice(-2);
				}).join('');
			};
			var background = computed.backgroundColor;

			return {
				pageId: pageId,
				id: id,
				tag: element.tagName.toLowerCase(),
				label: text.slice(0, 100) || element.getAttribute('alt') || element.getAttribute('title') || '',
				textNodes: textNodes,
				href: element.getAttribute('href'),
				src: element.getAttribute('src'),
				alt: element.getAttribute('alt'),
				title: element.getAttribute('title'),
				placeholder: element.getAttribute('placeholder'),
				value: element.hasAttribute('value') ? element.getAttribute('value') : (['input', 'textarea', 'button'].indexOf(element.tagName.toLowerCase()) !== -1 ? element.value : null),
				ariaLabel: element.getAttribute('aria-label'),
				hidden: element.hidden,
				parentId: parentId,
				siblings: siblings,
				canMove: !!(parentId && siblings.length > 1 && element !== document.querySelector('header') && element !== document.querySelector('main') && element !== document.querySelector('footer')),
				canRemove: !element.matches('header, main, footer, [role="contentinfo"]'),
				style: {
					color: asHex(computed.color),
					background: background === 'rgba(0, 0, 0, 0)' ? '' : asHex(background),
					font_size: Math.round(parseFloat(computed.fontSize) || 0),
					padding: Math.round(parseFloat(computed.paddingTop) || 0),
					radius: Math.round(parseFloat(computed.borderTopLeftRadius) || 0)
				}
			};
		};

		customizePreview.bind('pt-page-edit-mode', function (data) {
			if (data && Number(data.pageId) === pageId) {
				setEditMode(data.enabled);
			} else {
				setEditMode(false);
			}
		});

		customizePreview.bind('pt-page-element-remove', function (data) {
			if (!data || Number(data.pageId) !== pageId || !data.elementId) {
				return;
			}
			homeLayout.removePageElement(data.elementId);
		});

		customizePreview.bind('pt-page-elements-restore', function (data) {
			if (!data || Number(data.pageId) !== pageId) {
				return;
			}
			homeLayout.restorePageElements();
		});

		document.addEventListener('pointerover', function (event) {
			if (!editMode) {
				return;
			}
			var element = targetElement(event.target);
			if (element === hoveredElement) {
				return;
			}
			if (hoveredElement) {
				hoveredElement.removeAttribute('data-pt-page-edit-hover');
			}
			hoveredElement = element;
			if (hoveredElement) {
				hoveredElement.setAttribute('data-pt-page-edit-hover', 'true');
			}
		}, true);

		document.addEventListener('click', function (event) {
			if (!editMode) {
				return;
			}
			var element = targetElement(event.target);
			if (!element) {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
			event.stopImmediatePropagation();
			customizePreview.send('pt-page-element-selected', describeElement(element));
		}, true);
	};

	initializePageElementEditor();
	customize.bind('preview-ready', initializePageElementEditor);
	window.addEventListener('load', initializePageElementEditor);
})(window.wp && window.wp.customize, window.PTHomeLayout);
