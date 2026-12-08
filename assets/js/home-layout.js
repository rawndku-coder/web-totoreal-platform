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

		if (block.type === 'text') {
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
		if (!main || !main.querySelector('[data-home-section]')) {
			return;
		}

		Array.prototype.forEach.call(main.querySelectorAll('[data-home-custom-block]'), function (block) {
			block.parentNode.removeChild(block);
		});
		if (!Array.isArray(blocks)) {
			return;
		}

		var afterTargets = Object.create(null);
		blocks.forEach(function (block) {
			if (!block || typeof block.section !== 'string' || !/^(before|after)$/.test(block.position)) {
				return;
			}
			var target = main.querySelector('[data-home-section="' + block.section + '"]');
			var element = createCustomBlock(block);
			if (!target || !element) {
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
	};

	window.PTHomeLayout = { apply: apply };
	apply(window.PT_HOME_LAYOUT);
})(window, document);
