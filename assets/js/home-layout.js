(function (window, document) {
	'use strict';

	var reorder = function (container, attribute, order) {
		if (!container || !Array.isArray(order)) {
			return;
		}

		var children = Array.prototype.slice.call(container.children);
		var reordered = [];
		var seen = Object.create(null);

		order.forEach(function (key) {
			if (typeof key !== 'string') {
				return;
			}

			children.forEach(function (item, index) {
				if (!seen[index] && item.getAttribute(attribute) === key) {
					reordered.push(item);
					seen[index] = true;
				}
			});
		});

		children.forEach(function (item, index) {
			if (!seen[index]) {
				reordered.push(item);
			}
		});

		var fragment = document.createDocumentFragment();
		reordered.forEach(function (item) {
			fragment.appendChild(item);
		});
		container.appendChild(fragment);
	};

	var appendSafeHtml = function (container, html) {
		var allowedTags = 'a,blockquote,br,code,div,em,h1,h2,h3,h4,h5,h6,hr,i,img,li,ol,p,pre,small,span,strong,sub,sup,table,tbody,td,th,thead,tr,u,ul'.split(',');
		var parsed = new window.DOMParser().parseFromString(String(html || ''), 'text/html');
		var copyNode = function (node) {
			if (node.nodeType === 3) {
				return document.createTextNode(node.nodeValue);
			}
			if (node.nodeType !== 1) {
				return null;
			}

			var tag = node.tagName.toLowerCase();
			if (allowedTags.indexOf(tag) === -1) {
				return null;
			}

			var clean = document.createElement(tag);
			if (tag === 'a' && node.hasAttribute('href')) {
				var href = node.getAttribute('href').trim();
				if (/^(https?:|mailto:|tel:|#|\/|\.\.?\/)/i.test(href)) {
					clean.setAttribute('href', href);
				}
			}
			if (tag === 'img') {
				var src = (node.getAttribute('src') || '').trim();
				if (!/^(https?:|\/|\.\.?\/)/i.test(src)) {
					return null;
				}
				clean.setAttribute('src', src);
				clean.setAttribute('alt', node.getAttribute('alt') || '');
				clean.loading = 'lazy';
			}
			['title', 'aria-label'].forEach(function (attribute) {
				if (node.hasAttribute(attribute)) {
					clean.setAttribute(attribute, node.getAttribute(attribute));
				}
			});

			Array.prototype.forEach.call(node.childNodes, function (child) {
				var safeChild = copyNode(child);
				if (safeChild) {
					clean.appendChild(safeChild);
				}
			});
			return clean;
		};

		Array.prototype.forEach.call(parsed.body.childNodes, function (node) {
			var safeNode = copyNode(node);
			if (safeNode) {
				container.appendChild(safeNode);
			}
		});
	};

	var pageElements = Object.create(null);
	var pageTextNodes = Object.create(null);
	var pageTextIds = Object.create(null);
	var removedElements = Object.create(null);

	var removePageElement = function (elementId) {
		var element = pageElements[elementId];
		if (!element || !element.parentNode || removedElements[elementId]) {
			return;
		}
		removedElements[elementId] = {
			element: element,
			parent: element.parentNode,
			nextSibling: element.nextSibling
		};
		element.remove();
	};

	var restorePageElement = function (elementId) {
		var removed = removedElements[elementId];
		if (!removed) {
			return;
		}
		if (removed.nextSibling && removed.nextSibling.parentNode === removed.parent) {
			removed.parent.insertBefore(removed.element, removed.nextSibling);
		} else {
			removed.parent.appendChild(removed.element);
		}
		delete removedElements[elementId];
	};

	var indexPageElements = function () {
		var roots = [
			{ element: document.querySelector('header'), id: 'header' },
			{ element: document.querySelector('main'), id: 'main' },
			{ element: document.querySelector('footer, [role="contentinfo"]'), id: 'footer' }
		].filter(function (root) {
			return !!root.element;
		});
		if (!roots.length) {
			return;
		}

		pageElements = Object.create(null);
		pageTextNodes = Object.create(null);
		pageTextIds = Object.create(null);
		roots.forEach(function (root) {
			var elements = [root.element].concat(Array.prototype.slice.call(root.element.querySelectorAll('*'))).filter(function (element) {
				return !element.closest('[data-home-custom-block]');
			});
			elements.forEach(function (element, elementIndex) {
				var elementId = element.getAttribute('data-pt-page-element');
				if (!elementId) {
					elementId = 'pt-element-' + root.id + '-' + elementIndex;
				}
				element.setAttribute('data-pt-page-element', elementId);
				pageElements[elementId] = element;
				pageTextIds[elementId] = [];
			});

			var textIndexes = Object.create(null);
			var walker = document.createTreeWalker(root.element, 4);
			var node;
			while ((node = walker.nextNode())) {
				if (!node.nodeValue || !node.nodeValue.trim() || !node.parentElement || node.parentElement.closest('script,style,svg')) {
					continue;
				}
				var elementId = node.parentElement.getAttribute('data-pt-page-element');
				if (!elementId) {
					continue;
				}
				var textIndex = textIndexes[elementId] || 0;
				var textId = elementId + '-text-' + textIndex;
				textIndexes[elementId] = textIndex + 1;
				pageTextNodes[textId] = node;
				pageTextIds[elementId].push({ id: textId, value: node.nodeValue });
			}
		});
	};

	var applyPageElementEdits = function (edits) {
		if (!edits || typeof edits !== 'object') {
			return;
		}

		var elementEdits = edits.elements && typeof edits.elements === 'object' ? edits.elements : {};
		Object.keys(elementEdits).forEach(function (elementId) {
			var element = pageElements[elementId];
			var edit = elementEdits[elementId];
			if (!element || !edit || typeof edit !== 'object') {
				return;
			}

			if (edit.text && typeof edit.text === 'object') {
				Object.keys(edit.text).forEach(function (textId) {
					if (pageTextNodes[textId] && typeof edit.text[textId] === 'string') {
						pageTextNodes[textId].nodeValue = edit.text[textId];
						if (pageTextNodes[textId].parentElement && pageTextNodes[textId].parentElement.tagName === 'TEXTAREA') {
							pageTextNodes[textId].parentElement.value = edit.text[textId];
						}
					}
				});
			}
			['href', 'src', 'alt', 'title', 'placeholder', 'value', 'aria-label'].forEach(function (attribute) {
				if (typeof edit[attribute] !== 'string') {
					return;
				}
				if (edit[attribute]) {
					element.setAttribute(attribute, edit[attribute]);
					if (attribute === 'value' && 'value' in element) {
						element.value = edit[attribute];
					}
				} else {
					element.removeAttribute(attribute);
					if (attribute === 'value' && 'value' in element) {
						element.value = '';
					}
				}
			});
			if (typeof edit.hidden === 'boolean') {
				element.hidden = edit.hidden;
			}
			if (edit.removed === true) {
				removePageElement(elementId);
			} else if (removedElements[elementId]) {
				restorePageElement(elementId);
			}

			var style = edit.style && typeof edit.style === 'object' ? edit.style : {};
			element.style.removeProperty('color');
			element.style.removeProperty('background-color');
			element.style.removeProperty('font-size');
			element.style.removeProperty('padding');
			element.style.removeProperty('border-radius');
			if (typeof style.color === 'string') {
				element.style.color = style.color;
			}
			if (typeof style.background === 'string') {
				element.style.backgroundColor = style.background;
			}
			if (typeof style.font_size === 'number' && style.font_size > 0) {
				element.style.fontSize = style.font_size + 'px';
			}
			if (typeof style.padding === 'number') {
				element.style.padding = style.padding + 'px';
			}
			if (typeof style.radius === 'number') {
				element.style.borderRadius = style.radius + 'px';
			}
		});

		var orders = edits.orders && typeof edits.orders === 'object' ? edits.orders : {};
		Object.keys(orders).forEach(function (parentId) {
			var parent = pageElements[parentId];
			var order = orders[parentId];
			if (!parent || !Array.isArray(order)) {
				return;
			}
			var children = Array.prototype.slice.call(parent.children);
			var byId = Object.create(null);
			var indexedChildren = [];
			children.forEach(function (child) {
				var childId = child.getAttribute('data-pt-page-element');
				if (childId) {
					byId[childId] = child;
					indexedChildren.push(child);
				}
			});
			var reordered = [];
			var moved = Object.create(null);
			order.forEach(function (childId) {
				if (byId[childId] && !moved[childId]) {
					reordered.push(byId[childId]);
					moved[childId] = true;
				}
			});
			indexedChildren.forEach(function (child) {
				var childId = child.getAttribute('data-pt-page-element');
				if (childId && !moved[childId]) {
					reordered.push(child);
				}
			});
			var placeholders = [];
			children.forEach(function (child) {
				if (child.hasAttribute('data-pt-page-element')) {
					var placeholder = document.createComment('');
					parent.replaceChild(placeholder, child);
					placeholders.push(placeholder);
				}
			});
			placeholders.forEach(function (placeholder, index) {
				parent.replaceChild(reordered[index], placeholder);
			});
		});
	};

	var createVideoFrame = function (url, title) {
		var parsed;
		try {
			parsed = new window.URL(url, window.location.href);
		} catch (error) {
			if (error instanceof TypeError) {
				return null;
			}
			throw error;
		}

		if (!/^https?:$/.test(parsed.protocol)) {
			return null;
		}

		var host = parsed.hostname.toLowerCase();
		var videoId = '';
		var embedUrl = '';
		if (host === 'youtu.be' || host === 'www.youtu.be') {
			videoId = parsed.pathname.split('/').filter(Boolean)[0] || '';
		} else if (host === 'youtube.com' || host === 'www.youtube.com' || host === 'm.youtube.com') {
			var youtubePath = parsed.pathname.match(/^\/(?:embed|shorts)\/([^/]+)/);
			videoId = parsed.searchParams.get('v') || (youtubePath ? youtubePath[1] : '');
		} else if (host === 'vimeo.com' || host === 'www.vimeo.com') {
			videoId = parsed.pathname.split('/').filter(Boolean)[0] || '';
			embedUrl = 'https://player.vimeo.com/video/' + videoId;
		} else if (host === 'player.vimeo.com') {
			var vimeoPath = parsed.pathname.match(/^\/video\/(\d+)/);
			videoId = vimeoPath ? vimeoPath[1] : '';
			embedUrl = 'https://player.vimeo.com/video/' + videoId;
		}

		if (!/^[\w-]{6,}$/.test(videoId) && !/^\d{6,}$/.test(videoId)) {
			return null;
		}
		if (!embedUrl) {
			embedUrl = 'https://www.youtube-nocookie.com/embed/' + videoId;
		}

		var frame = document.createElement('iframe');
		frame.src = embedUrl;
		frame.title = title || 'Embedded video';
		frame.loading = 'lazy';
		frame.referrerPolicy = 'strict-origin-when-cross-origin';
		frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
		frame.allowFullscreen = true;
		return frame;
	};

	var createCustomBlock = function (block) {
		if (!block || typeof block.id !== 'string' || typeof block.type !== 'string') {
			return null;
		}

		var section = document.createElement('section');
		var width = block.width === 'full-width' ? 'full-width' : 'contained';
		var background = /^(surface|primary)$/.test(block.background) ? block.background : 'transparent';
		var spacing = /^(compact|spacious)$/.test(block.spacing) ? block.spacing : 'normal';
		var alignment = /^(left|right)$/.test(block.align) ? block.align : 'center';
		var offset = Number(block.offset_x);
		offset = Number.isFinite(offset) ? Math.max(-150, Math.min(150, Math.round(offset))) : 0;
		section.className = 'section pt-home-custom-block pt-home-custom-block--' + width + ' pt-home-custom-block--' + background + ' pt-home-custom-block--spacing-' + spacing + ' pt-home-custom-block--align-' + alignment;
		section.setAttribute('data-home-custom-block', block.id);
		var container = document.createElement('div');
		container.className = 'container pt-home-custom-block__content';
		container.style.setProperty('--pt-home-block-x', offset + 'px');
		section.appendChild(container);

		if (block.type === 'advanced_course_card') {
			if (!block.title) {
				return null;
			}
			var courseCard = document.createElement('article');
			courseCard.className = 'premium-course-card';
			courseCard.setAttribute('data-home-custom-block', block.id);
			var courseIcon = document.createElement('span');
			courseIcon.className = 'premium-course-icon';
			var courseIconElement = document.createElement('i');
			courseIconElement.className = block.icon || 'fa-solid fa-code';
			courseIconElement.setAttribute('aria-hidden', 'true');
			courseIcon.appendChild(courseIconElement);
			var courseTitle = document.createElement('h2');
			courseTitle.textContent = block.title;
			var courseDescription = document.createElement('p');
			courseDescription.textContent = block.content || '';
			var courseFooter = document.createElement('div');
			courseFooter.className = 'premium-course-footer';
			var coursePrice = document.createElement('span');
			coursePrice.className = 'premium-price';
			var lessonCount = Number(block.lessons);
			lessonCount = Number.isFinite(lessonCount) ? Math.max(1, Math.min(999, Math.round(lessonCount))) : 14;
			coursePrice.textContent = block.price || '$9';
			var courseMeta = document.createElement('small');
			courseMeta.textContent = ' lifetime · ' + lessonCount + ' lessons';
			coursePrice.appendChild(courseMeta);
			courseFooter.appendChild(coursePrice);
			if (block.label && block.url && /^(https?:|#|\/|\.\.?\/)/i.test(block.url)) {
				var courseLink = document.createElement('a');
				courseLink.className = 'btn btn-solid xs';
				courseLink.href = block.url;
				courseLink.textContent = block.label;
				var courseArrow = document.createElement('i');
				courseArrow.className = 'fa-solid fa-arrow-right';
				courseArrow.setAttribute('aria-hidden', 'true');
				courseLink.appendChild(courseArrow);
				courseFooter.appendChild(courseLink);
			}
			courseCard.append(courseIcon, courseTitle, courseDescription, courseFooter);
			return courseCard;
		} else if (block.type === 'text') {
			if (block.title) {
				var heading = document.createElement('h2');
				heading.className = 'title';
				heading.textContent = block.title;
				container.appendChild(heading);
			}
			if (block.content) {
				var text = document.createElement('p');
				text.textContent = block.content;
				container.appendChild(text);
			}
		} else if (block.type === 'button') {
			if (!block.label || !block.url || !/^(https?:|mailto:|#|\/|\.\.?\/)/i.test(block.url)) {
				return null;
			}
			var actions = document.createElement('div');
			actions.className = 'pt-home-custom-block__actions';
			var button = document.createElement('a');
			button.className = 'btn btn-solid lg';
			button.textContent = block.label;
			button.href = block.url;
			actions.appendChild(button);
			container.appendChild(actions);
		} else if (block.type === 'image') {
			if (!block.image_url || !/^(https?:|\/|\.\.?\/)/i.test(block.image_url)) {
				return null;
			}
			var image = document.createElement('img');
			image.className = 'pt-home-custom-block__image';
			image.src = block.image_url;
			image.alt = block.alt || '';
			container.appendChild(image);
		} else if (block.type === 'html') {
			appendSafeHtml(container, block.html);
		} else if (block.type === 'video') {
			var video = createVideoFrame(block.video_url, block.content);
			if (!video) {
				return null;
			}
			var videoWrap = document.createElement('div');
			videoWrap.className = 'pt-home-video';
			videoWrap.appendChild(video);
			container.appendChild(videoWrap);
			if (block.content) {
				var caption = document.createElement('p');
				caption.className = 'pt-home-video-caption';
				caption.textContent = block.content;
				container.appendChild(caption);
			}
		} else if (block.type === 'gallery') {
			if (!Array.isArray(block.images) || !block.images.length) {
				return null;
			}
			var gallery = document.createElement('div');
			gallery.className = 'pt-home-gallery';
			block.images.slice(0, 12).forEach(function (src) {
				if (typeof src !== 'string' || !/^(https?:|\/|\.\.?\/)/i.test(src)) {
					return;
				}
				var galleryImage = document.createElement('img');
				galleryImage.src = src;
				galleryImage.alt = '';
				galleryImage.loading = 'lazy';
				gallery.appendChild(galleryImage);
			});
			if (!gallery.children.length) {
				return null;
			}
			container.appendChild(gallery);
		} else if (block.type === 'callout') {
			var callout = document.createElement('div');
			callout.className = 'pt-home-callout';
			if (block.title) {
				var calloutTitle = document.createElement('h2');
				calloutTitle.textContent = block.title;
				callout.appendChild(calloutTitle);
			}
			if (block.content) {
				var calloutText = document.createElement('p');
				calloutText.textContent = block.content;
				callout.appendChild(calloutText);
			}
			if (block.label && block.url && /^(https?:|mailto:|#|\/|\.\.?\/)/i.test(block.url)) {
				var calloutLink = document.createElement('a');
				calloutLink.className = 'btn btn-solid lg';
				calloutLink.textContent = block.label;
				calloutLink.href = block.url;
				callout.appendChild(calloutLink);
			}
			container.appendChild(callout);
		} else if (block.type === 'feature_cards') {
			if (block.title) {
				var featureHeading = document.createElement('h2');
				featureHeading.className = 'title';
				featureHeading.textContent = block.title;
				container.appendChild(featureHeading);
			}
			var features = (block.content || '').split(/\r?\n/).map(function (line) {
				return line.split('|').map(function (part) { return part.trim(); });
			}).filter(function (parts) {
				return parts[0];
			}).slice(0, 8);
			if (!features.length) {
				return null;
			}
			var featureGrid = document.createElement('div');
			featureGrid.className = 'pt-home-feature-grid';
			features.forEach(function (parts) {
				var card = document.createElement('article');
				card.className = 'pt-home-feature-card';
				var icon = document.createElement('i');
				icon.className = 'fa-solid fa-check';
				icon.setAttribute('aria-hidden', 'true');
				card.appendChild(icon);
				var cardTitle = document.createElement('h3');
				cardTitle.textContent = parts[0];
				card.appendChild(cardTitle);
				if (parts[1]) {
					var cardText = document.createElement('p');
					cardText.textContent = parts[1];
					card.appendChild(cardText);
				}
				featureGrid.appendChild(card);
			});
			container.appendChild(featureGrid);
		} else if (block.type === 'tutorial_card') {
			if (!block.title) {
				return null;
			}
			var languageLabels = {
				html: 'HTML',
				css: 'CSS',
				javascript: 'JavaScript',
				python: 'Python',
				php: 'PHP',
				mysql: 'MySQL'
			};
			var language = languageLabels[block.language] ? block.language : 'html';
			var level = /^(Intermediate|Advanced)$/.test(block.level) ? block.level : 'Beginner';
			var minutes = Number(block.minutes);
			minutes = Number.isFinite(minutes) ? Math.max(1, Math.min(999, Math.round(minutes))) : 10;
			var card = document.createElement('article');
			card.className = 'card lesson-card pt-home-tutorial-card';
			var cover = document.createElement('div');
			cover.className = 'lesson-cover lesson-cover-' + language;
			var icon = document.createElement('span');
			icon.className = 'lesson-icon';
			var iconElement = document.createElement('i');
			iconElement.className = block.icon || 'fa-solid fa-code';
			iconElement.setAttribute('aria-hidden', 'true');
			icon.appendChild(iconElement);
			var badge = document.createElement('span');
			badge.className = 'badge' + (level === 'Advanced' ? ' gold' : '');
			badge.textContent = level;
			var code = document.createElement('span');
			code.className = 'lesson-code';
			code.textContent = languageLabels[language];
			cover.append(icon, badge, code);
			var cardBody = document.createElement('div');
			cardBody.className = 'card-body';
			var meta = document.createElement('div');
			meta.className = 'lesson-meta';
			var languageMeta = document.createElement('span');
			languageMeta.textContent = languageLabels[language];
			var durationMeta = document.createElement('span');
			var clock = document.createElement('i');
			clock.className = 'fa-regular fa-clock';
			clock.setAttribute('aria-hidden', 'true');
			durationMeta.append(clock, document.createTextNode(' ' + minutes + ' min'));
			meta.append(languageMeta, durationMeta);
			var cardTitle = document.createElement('h3');
			cardTitle.textContent = block.title;
			var summary = document.createElement('p');
			summary.textContent = block.content || '';
			var foot = document.createElement('div');
			foot.className = 'lesson-foot';
			var levelMeta = document.createElement('span');
			var signal = document.createElement('i');
			signal.className = 'fa-solid fa-signal';
			signal.setAttribute('aria-hidden', 'true');
			levelMeta.append(signal, document.createTextNode(' ' + level));
			foot.appendChild(levelMeta);
			if (block.url && /^(https?:|#|\/|\.\.?\/)/i.test(block.url)) {
				var guideLink = document.createElement('a');
				guideLink.className = 'lesson-guide';
				guideLink.href = block.url;
				guideLink.textContent = 'Guide';
				foot.appendChild(guideLink);
			}
			cardBody.append(meta, cardTitle, summary, foot);
			card.append(cover, cardBody);
			container.appendChild(card);
		} else if (block.type === 'divider') {
			if (block.variant === 'space') {
				section.classList.add('pt-home-custom-block--spacer');
			} else {
				var divider = document.createElement('hr');
				divider.className = 'pt-home-divider';
				container.appendChild(divider);
			}
		} else {
			return null;
		}

		return section;
	};

	var renderCustomBlocks = function (blocks) {
		var main = document.querySelector('main');
		if (!main) {
			return;
		}

		Array.prototype.forEach.call(main.querySelectorAll('[data-home-custom-block]'), function (block) {
			block.parentNode.removeChild(block);
		});
		if (!Array.isArray(blocks)) {
			return;
		}

		var pageBeforeTarget = main.firstChild;
		var afterTargets = Object.create(null);
		var courseBeforeTarget = null;
		blocks.forEach(function (block) {
			if (!block || typeof block.section !== 'string' || !/^(before|after)$/.test(block.position)) {
				return;
			}
			var pageBlock = block.section === 'page';
			var target = pageBlock ? null : main.querySelector('[data-home-section="' + block.section + '"]');
			var element = createCustomBlock(block);
			if (!element) {
				return;
			}

			if (pageBlock) {
				if (block.type === 'advanced_course_card') {
					var courseGrid = main.querySelector('.premium-course-grid');
					if (courseGrid) {
						if (block.position === 'before') {
							courseBeforeTarget = courseBeforeTarget || courseGrid.firstChild;
							courseGrid.insertBefore(element, courseBeforeTarget);
						} else {
							courseGrid.appendChild(element);
						}
						return;
					}
				}
				if (block.position === 'before') {
					main.insertBefore(element, pageBeforeTarget);
				} else {
					main.appendChild(element);
				}
				return;
			}

			if (!target) {
				return;
			}

			if (block.position === 'before') {
				target.parentNode.insertBefore(element, target);
				return;
			}

			var key = block.section;
			var previous = afterTargets[key] || target;
			target.parentNode.insertBefore(element, previous.nextSibling);
			afterTargets[key] = element;
		});
	};

	var renderCustomPages = function (pages) {
		var header = document.querySelector('[data-home-layout="header-nav"]');
		var footer = document.querySelector('[data-home-layout="footer-quick-links"]');
		if (header && header.hasAttribute('data-native-menu')) {
			header = null;
		}
		if (footer && footer.hasAttribute('data-native-menu')) {
			footer = null;
		}
		var containers = [header, footer];

		containers.forEach(function (container) {
			if (!container) {
				return;
			}
			Array.prototype.forEach.call(container.querySelectorAll('[data-home-item^="custom-page-"]'), function (item) {
				item.parentNode.removeChild(item);
			});
		});

		if (!Array.isArray(pages)) {
			return;
		}

		pages.forEach(function (page) {
			if (!page || typeof page.id !== 'string' || typeof page.title !== 'string' || typeof page.slug !== 'string' || !page.title || !page.slug) {
				return;
			}

			var key = 'custom-page-' + page.id;
			var home = window.PT && window.PT.home ? window.PT.home : '/';
			var url = typeof page.url === 'string' && page.url ? page.url : home.replace(/\/?$/, '/') + encodeURIComponent(page.slug) + '/';
			if (!/^(https?:|\/)/i.test(url)) {
				return;
			}

			if (header) {
				var navLink = document.createElement('a');
				navLink.setAttribute('data-home-item', key);
				navLink.href = url;
				navLink.textContent = page.title;
				if (page.current) {
					navLink.className = 'active';
				}
				header.appendChild(navLink);
			}

			if (footer) {
				var footerItem = document.createElement('li');
				footerItem.setAttribute('data-home-item', key);
				var footerLink = document.createElement('a');
				footerLink.href = url;
				footerLink.textContent = page.title;
				footerItem.appendChild(footerLink);
				footer.appendChild(footerItem);
			}
		});
	};

	var apply = function (layout) {
		if (!layout) {
			return;
		}

		var main = document.querySelector('main');
		reorder(main, 'data-home-section', layout.sections);
		renderCustomPages(layout.pages);

		if (layout.items && typeof layout.items === 'object') {
			Object.keys(layout.items).forEach(function (group) {
				var container = document.querySelector('[data-home-layout="' + group + '"]');
				reorder(container, 'data-home-item', layout.items[group]);
			});
		}

		renderCustomBlocks(layout.blocks);
		var hiddenSections = Array.isArray(layout.hiddenSections) ? layout.hiddenSections : [];
		Array.prototype.forEach.call(document.querySelectorAll('main [data-home-section]'), function (section) {
			section.hidden = hiddenSections.indexOf(section.getAttribute('data-home-section')) !== -1;
		});
		applyPageElementEdits(layout.pageElementEdits);
	};

	indexPageElements();
	window.PTHomeLayout = {
		apply: apply,
		getPageElement: function (id) {
			return pageElements[id] || null;
		},
		getPageElementText: function (id) {
			return (pageTextIds[id] || []).map(function (item) {
				return {
					id: item.id,
					value: pageTextNodes[item.id] ? pageTextNodes[item.id].nodeValue : item.value
				};
			});
		},
		removePageElement: removePageElement,
		restorePageElement: restorePageElement,
		restorePageElements: function () {
			Object.keys(removedElements).forEach(restorePageElement);
		}
	};
	apply(window.PT_HOME_LAYOUT);
})(window, document);
