(function ($, customize) {
	'use strict';

	$(function () {
		if (!customize) {
			return;
		}

		var sectionList = $('.pt-home-section-order');
		var itemLists = $('.pt-home-layout-sortable');
		var sectionSetting = customize('pt_home_section_order');
		var itemSetting = customize('pt_home_item_order');
		var customPagesSetting = customize('pt_home_custom_pages');
		var customPagesControl = $('.pt-home-custom-pages-control');
		var customPagesList = customPagesControl.find('.pt-home-custom-pages-list');
		var customPagesError = customPagesControl.find('.pt-home-custom-pages-error');
		var visibilitySetting = customize('pt_home_hidden_sections');
		var visibilityControl = $('.pt-home-section-visibility');
		var sections = {
			hero: 'Hero',
			languages: 'Languages',
			tutorials: 'Popular Tutorials',
			courses: 'Advanced Courses',
			why: 'Why Choose Us',
			team: 'Team'
		};
		var pages = customPagesSetting ? $.extend(true, [], customPagesSetting.get() || []) : [];
		var editLinks = JSON.parse(customPagesControl.attr('data-edit-links') || '{}');
		var nextPageId = 1;

		var readOrder = function ($list, attribute) {
			return $list.children('[' + attribute + ']').map(function () {
				return $(this).attr(attribute);
			}).get();
		};

		var saveSectionOrder = function () {
			if (sectionSetting) {
				sectionSetting.set(readOrder(sectionList, 'data-section-key'));
			}
		};

		var saveItemOrder = function () {
			if (!itemSetting) {
				return;
			}

			var orders = {};
			itemLists.each(function () {
				var $list = $(this);
				orders[$list.attr('data-layout-group')] = readOrder($list, 'data-item-key');
			});
			itemSetting.set(orders);
		};

		var field = function (label, key, value, multiline) {
			var $label = $('<label class="pt-home-custom-block-field">').text(label);
			var $input = multiline ? $('<textarea>') : $('<input type="text">');
			$input.attr('data-block-field', key).val(value || '');
			return $label.append($input);
		};

		var selectField = function (label, key, value, options) {
			var $label = $('<label class="pt-home-custom-block-field">').text(label);
			var $select = $('<select>').attr('data-block-field', key);
			Object.keys(options).forEach(function (option) {
				$select.append($('<option>').val(option).text(options[option]));
			});
			$select.val(value);
			return $label.append($select);
		};

		var rangeField = function (label, key, value, min, max, step) {
			var $label = $('<label class="pt-home-custom-block-field">').text(label);
			var $input = $('<input type="range">').attr({
				'data-block-field': key,
				min: min,
				max: max,
				step: step
			}).val(value);
			var $output = $('<output class="pt-home-custom-block-range-value">').text(value + 'px');
			$input.on('input', function () {
				$output.text($(this).val() + 'px');
			});
			return $label.append($input, $output);
		};

		var initializeCustomBlockControl = function (customBlockControl) {
			var settingName = customBlockControl.attr('data-block-setting') || 'pt_home_custom_blocks';
			var customBlocksSetting = customize(settingName);
			var customBlockList = customBlockControl.find('.pt-home-custom-block-list');
			var widgetShortcuts = customBlockControl.find('.pt-home-widget-shortcuts');
			var widgetShortcutsError = widgetShortcuts.find('.pt-home-widget-shortcuts-error');
			var pageBuilder = customBlockControl.attr('data-page-builder') === 'true';
			var pageUrl = customBlockControl.attr('data-page-url') || '';
			var pageId = Number(customBlockControl.attr('data-page-id')) || 0;
			var blockSections = pageBuilder ? { page: 'Page content' } : sections;
			var blocks = customBlocksSetting ? $.extend(true, [], customBlocksSetting.get() || []) : [];
			var nextBlockId = 1;

			if (!customBlocksSetting || !customBlockList.length) {
				return;
			}

			if (pageBuilder && pageUrl) {
				var pageControl = customize.control(settingName);
				var pageSection = pageControl ? customize.section(pageControl.section()) : null;
				var openPagePreview = function (expanded) {
					if (expanded !== false && customize.previewer && customize.previewer.previewUrl) {
						customize.previewer.previewUrl.set(pageUrl);
					}
				};

				if (pageSection && pageSection.expanded) {
					pageSection.expanded.bind(openPagePreview);
					openPagePreview(pageSection.expanded.get());
				}
			}

		var renderCustomBlocks = function () {
			customBlockList.empty();

			blocks.forEach(function (block, index) {
				var $item = $('<li class="pt-home-custom-block-item">').attr('data-block-id', block.id);
				var $heading = $('<div class="pt-home-custom-block-heading">');
				var $drag = $('<button type="button" class="pt-home-custom-block-drag" aria-label="Drag to reorder">').text('Move');
				var labels = {
					text: 'Text',
					button: 'Button',
					image: 'Image',
					html: 'HTML',
					video: 'Video',
					gallery: 'Gallery',
					callout: 'Callout',
					feature_cards: 'Feature cards',
					tutorial_card: 'Tutorial card',
					advanced_course_card: 'Advanced course card',
					divider: 'Divider / spacer'
				};
				var $title = $('<strong>').text(labels[block.type] || 'Widget');
				var $actions = $('<span class="pt-home-custom-block-actions">');
				var $moveUp = $('<button type="button" class="button button-small pt-home-custom-block-move" data-block-direction="up" aria-label="Move block up">').text('\u2191');
				var $moveDown = $('<button type="button" class="button button-small pt-home-custom-block-move" data-block-direction="down" aria-label="Move block down">').text('\u2193');
				var $remove = $('<button type="button" class="button-link-delete pt-home-custom-block-remove">').text('Remove');
				var $fields = $('<div class="pt-home-custom-block-fields">');

				$moveUp.prop('disabled', index === 0);
				$moveDown.prop('disabled', index === blocks.length - 1);
				$actions.append($moveUp, $moveDown);
				$heading.append($drag, $title, $actions, $remove);
				if (block.type === 'text') {
					$fields.append(field('Heading', 'title', block.title));
					$fields.append(field('Text', 'content', block.content, true));
				} else if (block.type === 'button') {
					$fields.append(field('Button label', 'label', block.label));
					$fields.append(field('Button link', 'url', block.url));
				} else if (block.type === 'image') {
					$fields.append(field('Image URL', 'image_url', block.image_url));
					$fields.append(field('Image description (alt text)', 'alt', block.alt));
				} else if (block.type === 'html') {
					$fields.append(field('HTML elements', 'html', block.html, true));
				} else if (block.type === 'video') {
					$fields.append(field('YouTube or Vimeo URL', 'video_url', block.video_url));
					$fields.append(field('Video description', 'content', block.content));
				} else if (block.type === 'gallery') {
					$fields.append(field('Image URLs (one per line, up to 12)', 'images_text', block.images_text || (block.images || []).join('\n'), true));
				} else if (block.type === 'callout') {
					$fields.append(field('Heading', 'title', block.title));
					$fields.append(field('Text', 'content', block.content, true));
					$fields.append(field('Button label', 'label', block.label));
					$fields.append(field('Button link', 'url', block.url));
				} else if (block.type === 'feature_cards') {
					$fields.append(field('Section heading', 'title', block.title));
					$fields.append(field('Features (one per line: title | description)', 'content', block.content, true));
				} else if (block.type === 'tutorial_card') {
					$fields.append(field('Tutorial title', 'title', block.title));
					$fields.append(field('Summary', 'content', block.content, true));
					$fields.append(selectField('Language', 'language', block.language || 'html', {
						html: 'HTML',
						css: 'CSS',
						javascript: 'JavaScript',
						python: 'Python',
						php: 'PHP',
						mysql: 'MySQL'
					}));
					$fields.append(selectField('Level', 'level', block.level || 'Beginner', {
						Beginner: 'Beginner',
						Intermediate: 'Intermediate',
						Advanced: 'Advanced'
					}));
					$fields.append(field('Duration (minutes)', 'minutes', block.minutes || 10));
					$fields.append(field('Font Awesome icon classes', 'icon', block.icon || 'fa-solid fa-code'));
					$fields.append(field('Guide or lesson link', 'url', block.url));
				} else if (block.type === 'advanced_course_card') {
					$fields.append(field('Course title', 'title', block.title));
					$fields.append(field('Course description', 'content', block.content, true));
					$fields.append(field('Font Awesome icon classes', 'icon', block.icon || 'fa-solid fa-code'));
					$fields.append(field('Price', 'price', block.price || '$9'));
					$fields.append(field('Lesson count', 'lessons', block.lessons || 14));
					$fields.append(field('Button label', 'label', block.label || 'Preview course'));
					$fields.append(field('Course link', 'url', block.url));
				} else if (block.type === 'divider') {
					$fields.append(selectField('Divider style', 'variant', block.variant || 'line', {
						line: 'Line',
						space: 'Spacer'
					}));
				}

				if (block.type !== 'advanced_course_card') {
					$fields.append(selectField('Container width', 'width', block.width || 'contained', {
						contained: 'Contained',
						'full-width': 'Full width'
					}));
					$fields.append(selectField('Container background', 'background', block.background || 'transparent', {
						transparent: 'Transparent',
						surface: 'Theme surface',
						primary: 'Primary color'
					}));
					$fields.append(selectField('Container spacing', 'spacing', block.spacing || 'normal', {
						compact: 'Compact',
						normal: 'Normal',
						spacious: 'Spacious'
					}));
					$fields.append(selectField('Horizontal alignment', 'align', block.align || 'center', {
						left: 'Left',
						center: 'Center',
						right: 'Right'
					}));
					$fields.append(rangeField('Fine left / right adjustment', 'offset_x', Number(block.offset_x) || 0, -150, 150, 5));
				}
				if (!pageBuilder) {
					$fields.append(selectField('Place next to section', 'section', block.section, blockSections));
				}
				$fields.append(selectField('Position', 'position', block.position, {
					before: pageBuilder ? 'Before page content' : 'Before section',
					after: pageBuilder ? 'After page content' : 'After section'
				}));
				$item.append($heading, $fields);
				customBlockList.append($item);
			});
		};

		var saveCustomBlocks = function () {
			if (customBlocksSetting) {
				customBlocksSetting.set(blocks.slice());
			}
			if (pageBuilder && pageId && customize.previewer) {
				customize.previewer.send('pt-page-custom-blocks-updated', {
					pageId: pageId,
					blocks: blocks.slice()
				});
			}
		};

			customBlockControl.on('click', '[data-add-block]', function () {
				var type = $(this).attr('data-add-block');
				if (!/^(text|button|image|html|video|gallery|callout|feature_cards|tutorial_card|advanced_course_card|divider)$/.test(type)) {
					return;
				}

				var block = {
					id: 'custom-block-' + Date.now() + '-' + nextBlockId,
					type: type,
					title: /^(text|callout|feature_cards|tutorial_card|advanced_course_card)$/.test(type) ? (type === 'tutorial_card' ? 'New tutorial' : type === 'advanced_course_card' ? 'New advanced course' : 'New heading') : '',
					content: type === 'text' ? 'Add your text here.' : type === 'callout' ? 'Add your message here.' : type === 'feature_cards' ? 'Easy to use | A clear and simple experience' : type === 'tutorial_card' ? 'Add a short tutorial summary.' : type === 'advanced_course_card' ? 'Add a short course description.' : '',
					label: /^(button|callout|advanced_course_card)$/.test(type) ? (type === 'advanced_course_card' ? 'Preview course' : 'Learn more') : '',
					url: /^(button|callout|advanced_course_card)$/.test(type) ? (type === 'advanced_course_card' ? '/advanced-courses/' : pageBuilder ? '/' : '#languages') : '',
					video_url: '',
					image_url: '',
					images: [],
					images_text: '',
					alt: '',
					html: type === 'html' ? '<p>Add your HTML here.</p>' : '',
					variant: 'line',
					section: pageBuilder ? 'page' : 'hero',
					position: 'after',
					width: 'contained',
					background: 'transparent',
					spacing: 'normal',
					align: 'center',
					offset_x: 0,
					language: 'html',
					level: 'Beginner',
					minutes: 10,
					icon: 'fa-solid fa-code',
					price: '$9',
					lessons: 14
				};
				nextBlockId += 1;
				blocks.push(block);
				renderCustomBlocks();
				saveCustomBlocks();
			});

			widgetShortcuts.on('click', '[data-open-widget-area]', function () {
				var area = $(this).attr('data-open-widget-area');
				var widgetSection = customize.section('sidebar-widgets-' + area);
				if (widgetSection) {
					widgetShortcutsError.empty().prop('hidden', true);
					widgetSection.focus();
					return;
				}

				widgetShortcutsError.text('This widget area is unavailable. Reload the Customizer and try again.').prop('hidden', false);
			});

			customBlockControl.on('input change', '[data-block-field]', function () {
				var $item = $(this).closest('[data-block-id]');
				var id = $item.attr('data-block-id');
				var key = $(this).attr('data-block-field');
				var block = blocks.find(function (candidate) {
					return candidate.id === id;
				});

				if (block && key === 'images_text') {
					block.images_text = $(this).val();
					block.images = block.images_text.split(/\r?\n/).map(function (url) {
						return url.trim();
					}).filter(Boolean).slice(0, 12);
					saveCustomBlocks();
				} else if (block && Object.prototype.hasOwnProperty.call(block, key)) {
					block[key] = $(this).val();
					saveCustomBlocks();
				}
			});

			customBlockControl.on('click', '.pt-home-custom-block-remove', function () {
				var id = $(this).closest('[data-block-id]').attr('data-block-id');
				blocks = blocks.filter(function (block) {
					return block.id !== id;
				});
				renderCustomBlocks();
				saveCustomBlocks();
			});

			customBlockControl.on('click', '.pt-home-custom-block-move', function () {
				var $item = $(this).closest('[data-block-id]');
				var $target = $(this).attr('data-block-direction') === 'up' ? $item.prev() : $item.next();
				if (!$target.length) {
					return;
				}

				if ($(this).attr('data-block-direction') === 'up') {
					$item.insertBefore($target);
				} else {
					$item.insertAfter($target);
				}
				blocks = readOrder(customBlockList, 'data-block-id').map(function (id) {
					return blocks.find(function (block) {
						return block.id === id;
					});
				}).filter(Boolean);
				saveCustomBlocks();
				renderCustomBlocks();
			});

			customBlockList.sortable({
				axis: 'y',
				handle: '.pt-home-custom-block-drag',
				update: function () {
					var order = readOrder(customBlockList, 'data-block-id');
					blocks = order.map(function (id) {
						return blocks.find(function (block) {
							return block.id === id;
						});
					}).filter(Boolean);
					saveCustomBlocks();
					renderCustomBlocks();
				}
			});
			renderCustomBlocks();
		};

		$('.pt-home-custom-block-control').each(function () {
			initializeCustomBlockControl($(this));
		});

		var initializePageExistingEditor = function ($control) {
			var pageId = Number($control.attr('data-page-id'));
			var settingName = $control.attr('data-element-setting');
			var setting = settingName ? customize(settingName) : null;
			var $editor = $control.find('.pt-page-existing-editor');
			var $status = $editor.find('[data-page-edit-status]');
			var $fields = $editor.find('[data-page-edit-fields]');
			var $textFields = $editor.find('[data-page-edit-text]');
			var $attributes = $editor.find('[data-page-edit-attributes]');
			var $styles = $editor.find('[data-page-edit-style]');
			var $restoreRemoved = $editor.find('[data-page-edit-restore]');
			var pageUrl = $control.attr('data-page-url') || '';
			var selected = null;
			var active = false;
			var activateAfterPreviewLoad = false;
			var previewActivationTimer = null;

			if (!pageId || !setting || !$editor.length) {
				return;
			}

			var readEdits = function () {
				var value = setting.get() || {};
				return {
					elements: $.extend(true, {}, value.elements || {}),
					orders: $.extend(true, {}, value.orders || {})
				};
			};

			var saveField = function (elementId, fieldName, value) {
				var edits = readEdits();
				edits.elements[elementId] = edits.elements[elementId] || {};
				edits.elements[elementId][fieldName] = value;
				setting.set(edits);
			};

			var updateRestoreButton = function () {
				var edits = readEdits();
				var hasRemovedElements = Object.keys(edits.elements).some(function (elementId) {
					return edits.elements[elementId].removed === true;
				});
				$restoreRemoved.prop('hidden', !hasRemovedElements);
			};

			var makeField = function ($container, label, key, value, type, textId) {
				var $label = $('<label class="pt-home-custom-block-field">').text(label);
				var $input = type === 'textarea' ? $('<textarea>') : $('<input>').attr('type', type || 'text');
				$input.attr('data-existing-field', key);
				if (textId) {
					$input.attr('data-existing-text-id', textId);
				}
				if (type === 'color') {
					$input.val(/^#[0-9a-f]{6}$/i.test(value || '') ? value : '#ffffff');
				} else {
					$input.val(value == null ? '' : value);
				}
				$container.append($label.append($input));
				return $input;
			};

			var renderSelection = function (element) {
				selected = element;
				$textFields.empty();
				$attributes.empty();
				$styles.empty();
				$fields.prop('hidden', false);
				$editor.find('[data-page-edit-title]').text('Selected ' + element.tag + (element.label ? ': ' + element.label : ''));

				(element.textNodes || []).forEach(function (item, index) {
					makeField($textFields, 'Text ' + (index + 1), 'text', item.value, 'textarea', item.id);
				});
				if (element.href !== null) {
					makeField($attributes, 'Link URL', 'href', element.href, 'url');
				}
				if (element.src !== null) {
					makeField($attributes, 'Image URL', 'src', element.src, 'url');
				}
				if (element.alt !== null || element.tag === 'img') {
					makeField($attributes, 'Image description (alt text)', 'alt', element.alt, 'text');
				}
				if (element.title !== null) {
					makeField($attributes, 'Title attribute', 'title', element.title, 'text');
				}
				if (element.placeholder !== null || element.tag === 'input' || element.tag === 'textarea') {
					makeField($attributes, 'Placeholder', 'placeholder', element.placeholder, 'text');
				}
				if (element.value !== null) {
					makeField($attributes, 'Field value', 'value', element.value, 'text');
				}
				if (element.ariaLabel !== null) {
					makeField($attributes, 'Accessible label', 'aria-label', element.ariaLabel, 'text');
				}
				['color', 'background'].forEach(function (key) {
					makeField($styles, key === 'color' ? 'Text color' : 'Background color', key, element.style && element.style[key], 'color');
				});
				[
					{ key: 'font_size', label: 'Font size (px)', min: 0, max: 96 },
					{ key: 'padding', label: 'Padding (px)', min: 0, max: 120 },
					{ key: 'radius', label: 'Corner radius (px)', min: 0, max: 100 }
				].forEach(function (field) {
					var $input = makeField($styles, field.label, field.key, element.style && element.style[field.key], 'number');
					$input.attr({ min: field.min, max: field.max, step: 1 });
				});
				var $resetStyles = $('<button type="button" class="button button-small">').text('Reset style overrides');
				$styles.append($resetStyles);
				$resetStyles.on('click', function () {
					var edits = readEdits();
					if (edits.elements[element.id]) {
						delete edits.elements[element.id].style;
						setting.set(edits);
					}
				});

				$editor.find('[data-page-edit-hidden]').prop('checked', !!element.hidden);
				$editor.find('[data-page-edit-hidden]').prop('disabled', element.tag === 'main');
				$editor.find('[data-page-edit-move="up"]').prop('disabled', !element.canMove || (element.siblings || []).indexOf(element.id) <= 0);
				$editor.find('[data-page-edit-move="down"]').prop('disabled', !element.canMove || (element.siblings || []).indexOf(element.id) === (element.siblings || []).length - 1);
				$editor.find('[data-page-edit-remove]').prop('disabled', !element.canRemove);
				$status.text('Edit the selected element here. Changes appear in the preview and are saved when you Publish.');
			};

			$editor.on('input change', '[data-existing-field]', function () {
				if (!selected) {
					return;
				}
				var $input = $(this);
				var key = $input.attr('data-existing-field');
				var value = $input.val();
				if (key === 'text') {
					var edits = readEdits();
					edits.elements[selected.id] = edits.elements[selected.id] || {};
					edits.elements[selected.id].text = edits.elements[selected.id].text || {};
					edits.elements[selected.id].text[$input.attr('data-existing-text-id')] = value;
					setting.set(edits);
				} else if (['color', 'background', 'font_size', 'padding', 'radius'].indexOf(key) !== -1) {
					var styleEdits = readEdits();
					styleEdits.elements[selected.id] = styleEdits.elements[selected.id] || {};
					styleEdits.elements[selected.id].style = styleEdits.elements[selected.id].style || {};
					styleEdits.elements[selected.id].style[key] = key === 'font_size' || key === 'padding' || key === 'radius' ? Number(value) : value;
					setting.set(styleEdits);
				} else {
					saveField(selected.id, key, value);
				}
			});

			$editor.on('change', '[data-page-edit-hidden]', function () {
				if (selected) {
					saveField(selected.id, 'hidden', this.checked);
				}
			});

			$editor.on('click', '[data-page-edit-move]', function () {
				if (!selected || !selected.canMove || !selected.parentId) {
					return;
				}
				var order = selected.siblings.slice();
				var index = order.indexOf(selected.id);
				var nextIndex = index + ($(this).attr('data-page-edit-move') === 'up' ? -1 : 1);
				if (index < 0 || nextIndex < 0 || nextIndex >= order.length) {
					return;
				}
				var moved = order[index];
				order[index] = order[nextIndex];
				order[nextIndex] = moved;
				var edits = readEdits();
				edits.orders[selected.parentId] = order;
				setting.set(edits);
				selected.siblings = order;
				$editor.find('[data-page-edit-move="up"]').prop('disabled', index + (nextIndex < index ? -1 : 1) <= 0);
				$editor.find('[data-page-edit-move="down"]').prop('disabled', index + (nextIndex > index ? 1 : -1) >= order.length - 1);
				$status.text('Element moved. The preview shows its new position.');
			});

			$editor.on('click', '[data-page-edit-remove]', function () {
				if (!selected || !selected.canRemove) {
					return;
				}
				if (!window.confirm('Remove this element from the page? You can restore it before publishing or later with Restore removed elements.')) {
					return;
				}
				saveField(selected.id, 'removed', true);
				if (customize.previewer) {
					customize.previewer.send('pt-page-element-remove', {
						pageId: pageId,
						elementId: selected.id
					});
				}
				$fields.prop('hidden', true);
				selected = null;
				updateRestoreButton();
				$status.text('Element removed from the preview. Publish to save this change.');
			});

			$editor.on('click', '[data-page-edit-restore]', function () {
				var edits = readEdits();
				Object.keys(edits.elements).forEach(function (elementId) {
					if (edits.elements[elementId].removed === true) {
						delete edits.elements[elementId].removed;
					}
				});
				setting.set(edits);
				if (customize.previewer) {
					customize.previewer.send('pt-page-elements-restore', { pageId: pageId });
				}
				updateRestoreButton();
				$status.text('Removed elements restored in the preview.');
			});

			var sendMode = function (enabled) {
				active = enabled;
				selected = null;
				$fields.prop('hidden', true);
				$editor.find('[data-page-edit-start]').prop('disabled', enabled);
				$editor.find('[data-page-edit-stop]').prop('disabled', !enabled);
				$status.text(enabled ? 'Click an existing element in the preview to edit it.' : 'Navigate the preview to this page, then start selecting.');
				if (customize.previewer) {
					customize.previewer.send('pt-page-edit-mode', { pageId: pageId, enabled: enabled });
				}
			};

			if (customize.previewer && customize.previewer.bind) {
				customize.previewer.bind('previewed', function () {
					if (activateAfterPreviewLoad) {
						activateAfterPreviewLoad = false;
						sendMode(true);
					}
				});
				customize.previewer.bind('ready', function () {
					if (activateAfterPreviewLoad) {
						activateAfterPreviewLoad = false;
						sendMode(true);
					}
				});
			}

			$editor.on('click', '[data-page-edit-start]', function () {
				sendMode(true);
			});
			$editor.on('click', '[data-page-edit-open]', function () {
				if (pageUrl && customize.previewer && customize.previewer.previewUrl) {
					activateAfterPreviewLoad = true;
					customize.previewer.previewUrl.set(pageUrl);
				}
				sendMode(true);
				window.clearTimeout(previewActivationTimer);
				previewActivationTimer = window.setTimeout(function () {
					if (active) {
						sendMode(true);
					}
				}, 500);
			});
			$editor.on('click', '[data-page-edit-stop]', function () {
				sendMode(false);
			});
			customize.previewer.bind('pt-page-element-selected', function (element) {
				if (element && Number(element.pageId) === pageId) {
					renderSelection(element);
				}
			});
			setting.bind(updateRestoreButton);
			updateRestoreButton();
		};

		$('.pt-home-custom-block-control[data-page-builder="true"]').each(function () {
			initializePageExistingEditor($(this));
		});

		var saveCustomPages = function () {
			if (customPagesSetting) {
				customPagesSetting.set(pages.slice());
			}
		};

		var customPageKey = function (page) {
			return 'custom-page-' + page.id;
		};

		var syncPageMenuItems = function () {
			['header-nav', 'footer-quick-links'].forEach(function (group) {
				var $list = itemLists.filter(function () {
					return $(this).attr('data-layout-group') === group;
				});
				var labels = {};
				pages.forEach(function (page) {
					labels[customPageKey(page)] = page.title || 'Untitled page';
				});
				var $items = $list.children('[data-item-key^="custom-page-"]');

				$items.each(function () {
					if (!Object.prototype.hasOwnProperty.call(labels, $(this).attr('data-item-key'))) {
						$(this).remove();
					}
				});

				Object.keys(labels).forEach(function (key) {
					var $item = $list.children('[data-item-key]').filter(function () {
						return $(this).attr('data-item-key') === key;
					});
					if (!$item.length) {
						$item = $('<li class="pt-home-layout-item">').attr('data-item-key', key);
						$item.append($('<button type="button" class="pt-home-layout-drag" aria-label="Drag to reorder menu link">').text('Move'));
						$item.append($('<span>').text(labels[key]));
						$item.append($('<span class="pt-home-layout-actions">')
							.append($('<button type="button" class="pt-home-layout-move" data-direction="up" aria-label="Move page link up">').text('\u2191'))
							.append($('<button type="button" class="pt-home-layout-move" data-direction="down" aria-label="Move page link down">').text('\u2193')));
						$list.append($item);
					} else {
						$item.children('span').not('.pt-home-layout-actions').text(labels[key]);
					}
				});

				if ($list.data('ui-sortable')) {
					$list.sortable('refresh');
				}
			});
		};

		var pageField = function (label, key, value, disabled, multiline) {
			var $label = $('<label class="pt-home-custom-page-field">').text(label);
			var $input = multiline ? $('<textarea>') : $('<input type="text">');
			$input.attr('data-custom-page-field', key).val(value || '').prop('disabled', !!disabled);
			return $label.append($input);
		};

		var renderCustomPages = function () {
			customPagesList.empty();

			pages.forEach(function (page) {
				var savedPage = Number(page.page_id) > 0;
				var $item = $('<fieldset class="pt-home-custom-page-item">').attr('data-custom-page-id', page.id);
				var $heading = $('<div class="pt-home-custom-page-heading">');
				var $title = $('<strong>').text(page.title || 'Untitled page');
				var $remove = $('<button type="button" class="button-link-delete pt-home-custom-page-remove">').text('Remove link');
				var $fields = $('<div class="pt-home-custom-page-fields">');
				$heading.append($title, $remove);
				$fields.append(pageField('Page title', 'title', page.title, savedPage));
				$fields.append(pageField('URL slug', 'slug', page.slug, savedPage));
				$fields.append(pageField('Page content', 'content', page.content, savedPage, true));

				if (savedPage) {
					var editUrl = editLinks[page.id];
					if (editUrl) {
						$fields.append($('<a class="pt-home-custom-page-edit" target="_blank" rel="noopener noreferrer">')
							.attr('href', editUrl).text('Edit page in WordPress'));
					}
					$fields.append($('<p class="description">').text('This page is live. Removing this entry removes its menu links, not the page.'));
				} else {
					$fields.append($('<p class="description">').text('This page is created when you click Publish.'));
				}

				$item.append($heading, $fields);
				customPagesList.append($item);
			});

			syncPageMenuItems();
		};

		if (sectionList.length) {
			sectionList.sortable({
				axis: 'y',
				handle: '.pt-home-section-drag',
				update: saveSectionOrder
			});
		}

		if (itemLists.length) {
			itemLists.sortable({
				axis: 'y',
				handle: '.pt-home-layout-drag',
				update: saveItemOrder
			});
		}

		$('.pt-home-layout-group').on('toggle', function () {
			if (this.open) {
				$(this).find('.pt-home-layout-sortable').sortable('refresh');
			}
		});

		$(document).on('click', '.pt-home-section-move, .pt-home-layout-move', function () {
			var $button = $(this);
			var $item = $button.closest('[data-section-key], [data-item-key]');
			var $target = $button.data('direction') === 'up' ? $item.prev() : $item.next();

			if (!$target.length) {
				return;
			}

			if ($button.data('direction') === 'up') {
				$item.insertBefore($target);
			} else {
				$item.insertAfter($target);
			}

			if ($item.closest('.pt-home-section-order').length) {
				saveSectionOrder();
			} else {
				saveItemOrder();
			}
		});

		visibilityControl.on('change', '[data-section-visibility]', function () {
			if (!visibilitySetting) {
				return;
			}
			var hidden = visibilitySetting.get() || [];
			var key = $(this).attr('data-section-visibility');
			hidden = hidden.filter(function (section) {
				return section !== key;
			});
			if (!this.checked) {
				hidden.push(key);
			}
			visibilitySetting.set(hidden);
		});

		customPagesControl.on('click', '[data-add-custom-page]', function () {
			if (!customPagesSetting) {
				return;
			}

			pages.push({
				id: 'custom-page-' + Date.now() + '-' + nextPageId,
				title: 'New page',
				slug: 'new-page',
				content: '',
				page_id: 0
			});
			nextPageId += 1;
			renderCustomPages();
			saveCustomPages();
			saveItemOrder();
		});

		customPagesControl.on('input change', '[data-custom-page-field]', function () {
			var $item = $(this).closest('[data-custom-page-id]');
			var id = $item.attr('data-custom-page-id');
			var key = $(this).attr('data-custom-page-field');
			var page = pages.find(function (candidate) {
				return candidate.id === id;
			});
			if (page && Object.prototype.hasOwnProperty.call(page, key)) {
				page[key] = $(this).val();
				$item.find('strong').first().text(page.title || 'Untitled page');
				saveCustomPages();
				syncPageMenuItems();
				saveItemOrder();
			}
		});

		customPagesControl.on('click', '.pt-home-custom-page-remove', function () {
			var id = $(this).closest('[data-custom-page-id]').attr('data-custom-page-id');
			pages = pages.filter(function (page) {
				return page.id !== id;
			});
			renderCustomPages();
			saveCustomPages();
			saveItemOrder();
		});

		customize.bind('saved', function (response) {
			if (!response || !response.pt_home_custom_pages) {
				return;
			}

			pages = response.pt_home_custom_pages.pages || pages;
			editLinks = response.pt_home_custom_pages.edit_links || {};
			customPagesSetting.set(pages, { silent: true });
			renderCustomPages();
			if (response.pt_home_custom_pages.errors && response.pt_home_custom_pages.errors.length) {
				customPagesError.text(response.pt_home_custom_pages.errors.join(' ')).prop('hidden', false);
			} else {
				customPagesError.empty().prop('hidden', true);
			}
		});

		if (customPagesList.length) {
			renderCustomPages();
		}
	});
})(jQuery, window.wp && window.wp.customize);
