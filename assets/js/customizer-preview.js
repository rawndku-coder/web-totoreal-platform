(function (customize, homeLayout) {
	'use strict';

	if (!customize || !homeLayout) {
		return;
	}

	var applyLayout = function () {
		homeLayout.apply({
			sections: customize('pt_home_section_order').get(),
			items: customize('pt_home_item_order').get(),
			blocks: customize('pt_home_custom_blocks').get(),
			hiddenSections: customize('pt_home_hidden_sections').get(),
			pages: customize('pt_home_custom_pages').get()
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

	customize('pt_home_hidden_sections', function (setting) {
		setting.bind(applyLayout);
	});

	customize('pt_home_custom_pages', function (setting) {
		setting.bind(applyLayout);
	});
})(window.wp && window.wp.customize, window.PTHomeLayout);
