function updateCartCount(quantity) {
	let cartCount = document.getElementById('cd-cart__count');
	let cartCountItems = cartCount.getElementsByTagName('li');
	if (quantity === 0) {
		jQuery('#js-cd-cart').addClass('cd-cart--empty');
	} else {
		var actual = quantity;
		var next = quantity + 1;
		jQuery('#cd-cart__count').addClass('cd-cart__count--update');
		setTimeout(function () {
			cartCountItems[0].innerText = actual.toString();
		}, 150);
		setTimeout(function () {
			jQuery('#cd-cart__count').removeClass('cd-cart__count--update');
		}, 200);
		setTimeout(function () {
			cartCountItems[1].innerText = next.toString();
		}, 230);
		if (jQuery('#js-cd-cart').hasClass('cd-cart--empty')) {
			jQuery('#js-cd-cart').removeClass('cd-cart--empty');
		}
	}

}
function itz_camp_update_cart(action = 'add', id, name = "", image = "", price = 0, stock = 0, quantity = 0) {
	let current_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
	id = parseInt(id);
	let status = 'error';
	if (!Array.isArray(current_cart)) {
		current_cart = []
	}
	if (action === 'remove') {
		for (let i = 0; i < current_cart.length; i++) {
			if (current_cart[i].id === id) {
				current_cart.splice(i, 1);
				break;
			}
		}
	} else {
		price = parseFloat(price);
		stock = parseInt(stock);
		quantity = parseInt(quantity);
		if (quantity === 0) {
			for (let i = 0; i < current_cart.length; i++) {
				if (current_cart[i].id === id) {
					current_cart.splice(i, 1);
					break;
				}
			}
		} else {
			let cart_item_existed = false;
			let cart_item_index = 0;
			for (let i = 0; i < current_cart.length; i++) {
				if (current_cart[i].id === id) {
					cart_item_existed = true;
					cart_item_index = i;
					break;
				}
			}
			if (cart_item_existed === false) {
				let cart_item = {
					id: id,
					name: name,
					image: image,
					price: price,
					stock: stock,
					quantity: quantity
				}
				current_cart.push(cart_item);
				status = 'success';
			} else {
				let new_quantity = 0;
				if (action === 'replace') {
					new_quantity = quantity;
				} else {
					new_quantity = parseInt(current_cart[cart_item_index].quantity) + quantity;
				}
				if (new_quantity > stock) {
					status = 'error';
				} else {
					current_cart[cart_item_index].quantity = new_quantity;
					current_cart[cart_item_index].name = name;
					current_cart[cart_item_index].price = price;
					current_cart[cart_item_index].stock = stock;
					current_cart[cart_item_index].image = image;
					status = 'success';
				}
			}
		}
	}
	localStorage.setItem('itz_camp_cart', JSON.stringify(current_cart));
	return status;
}

function itz_location_update_cart(action = 'add', selector) {
	let title = selector.data('title');
	let start = selector.data('start');
	let range = selector.data('range');
	let price = selector.data('price');
	let lane = selector.data('lane');
	let machine = selector.data('machine');
	let mat = selector.data('mat');
	let mound = selector.data('mound');
	let hittrax = selector.data('hittrax');
	let sport = jQuery('#itz_location_search_sport').val();
	let current_cart = JSON.parse(localStorage.getItem("itz_location_cart"));
	let status = 'error';
	if (!Array.isArray(current_cart)) {
		current_cart = []
	}
	if (action === 'remove') {
		for (let i = 0; i < current_cart.length; i++) {
			if (current_cart[i].start === start && current_cart[i].range === range && current_cart[i].price === price && current_cart[i].lane === lane && current_cart[i].machine === machine && current_cart[i].mat === mat && current_cart[i].mound === mound && current_cart[i].hittrax === hittrax) {
				current_cart.splice(i, 1);
				break;
			}
		}
	} else {
		let cart_item_existed = false;
		let cart_item_index = 0;
		for (let i = 0; i < current_cart.length; i++) {
			if (current_cart[i].start === start && current_cart[i].range === range && current_cart[i].price === price && current_cart[i].lane === lane && current_cart[i].machine === machine && current_cart[i].mat === mat && current_cart[i].mound === mound && current_cart[i].hittrax === hittrax) {
				cart_item_existed = true;
				cart_item_index = i;
				break;
			}
		}
		if (cart_item_existed === false) {
			let cart_item = {
				title: title,
				sport: sport,
				start: start,
				range: range,
				price: price,
				lane: lane,
				machine: machine,
				mat: mat,
				mound: mound,
				hittrax: hittrax,
			}
			current_cart.push(cart_item);
			status = 'success';
		} else {
			status = 'error';
		}
	}
	localStorage.setItem('itz_location_cart', JSON.stringify(current_cart));
	return status;
}

function itz_lesson_update_cart(action = 'add_lesson', selector) {
	let title = selector.data("title");
	let start = selector.data("start");
	let range = selector.data("range");
	let price = selector.data("session-price");

	// let location_type = selector.data("location-type");
	// let location_id = selector.data("location-id");
	// let lane = selector.data("lane");
	
	let player = selector.data("player");
	let lesson = selector.data("session-type");
	let sport = selector.data("sport");
	let coach = selector.data("coach");
	let type = selector.data("type");
	let id = selector.data("id");
	let cart_package_id = selector.data("cart-package-id");

	let booking_mode = selector.data("booking-mode");

	let current_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
	let status = 'error';
	if (!Array.isArray(current_cart)) {
		current_cart = [];
	}
	if (action === 'remove') {
		for (let i = 0; i < current_cart.length; i++) {
			if (
				(type == "single_lesson" &&
					current_cart[i].start === start &&
					current_cart[i].range === range &&
					current_cart[i].player === player &&
					current_cart[i].lesson === lesson) ||
				(type == "package_lesson" &&
					current_cart[i].id === id)
			) {
				current_cart.splice(i, 1);
				if (type == "single_lesson" && cart_package_id) {
					for (let j = 0; j < current_cart.length; j++) {
						if (current_cart[j].type == "package_lesson" && cart_package_id == current_cart[j].id) {
							current_cart[j].attached_lesson = current_cart[j].attached_lesson - 1;
						}
					}
				}
				if (type == "package_lesson") {
					for (let j = 0; j < current_cart.length; j++) {
						if (current_cart[j].type == "single_lesson" && current_cart[j].cart_package_id == id) {
							current_cart[j].cart_package_id = 0;
						}
					}
				}
				break;
			}
		}
	} else if (action === 'add_lesson') {
		let available_package_ids = selector.data('package-ids').toString();
		let available_package_ids_arr = available_package_ids.split(',').map(x => +x);
		let cart_item_existed = false;
		let cart_item_index = 0;
		for (let i = 0; i < current_cart.length; i++) {
			if (
				current_cart[i].start === start &&
				current_cart[i].range === range &&
				current_cart[i].price === price &&
				current_cart[i].player === player &&
				current_cart[i].lesson === lesson &&
				current_cart[i].type === 'single_lesson'
			) {
				cart_item_existed = true;
				cart_item_index = i;
				break;
			}
		}
		if (cart_item_existed === false) {
			let cart_item = {
				type: 'single_lesson',
				title: title,
				start: start,
				range: range,
				price: price,
				package_ids: available_package_ids,
				// location_type: location_type,
				// location_id: location_id,
				// lane: lane,
				player: player,
				lesson: lesson,
				sport: sport,
				coach: coach
			};
			for (let i = 0; i < current_cart.length; i++) {
				if (current_cart[i].type == 'package_lesson' 
					&& current_cart[i].attached_lesson < current_cart[i].max_lesson 
					&& available_package_ids_arr.includes(parseInt(current_cart[i].package_id)) 
				) {
					cart_item.cart_package_id = current_cart[i].id;
					current_cart[i].attached_lesson = current_cart[i].attached_lesson + 1;
					break;
				}
			}
			current_cart.push(cart_item);
			status = "success";
		} else {
			status = "error";
		}
	} else if (action === 'add_package') {
		let available_package_ids = selector.data('package-ids').toString();
		let available_package_ids_arr = available_package_ids.split(',').map(x => +x);
		let cart_item_existed = false;
		let cart_item_index = 0;
		for (let i = 0; i < current_cart.length; i++) {
			if (
				current_cart[i].start === start &&
				current_cart[i].range === range &&
				current_cart[i].price === price &&
				current_cart[i].player === player &&
				current_cart[i].lesson === lesson &&
				current_cart[i].type === 'single_lesson'
			) {
				cart_item_existed = true;
				cart_item_index = i;
				break;
			}
		}
		if (cart_item_existed === false) {
			let cart_item = {
				type: 'single_lesson',
				title: title,
				start: start,
				range: range,
				price: price,
				package_ids: available_package_ids,
				// location_type: location_type,
				// location_id: location_id,
				// lane: lane,
				player: player,
				lesson: lesson,
				sport: sport,
				coach: coach,
				// category: lesson_category,
				// booking_mode: booking_mode
			};
			current_cart.push(cart_item);
			status = "success";
		} else {
			status = "error";
		}
		let package_id = selector.data('package-id');
		let package_name = selector.data('package-name');
		let package_price = selector.data('package-price');
		// let package_category_ids = selector.data('package-category-ids');
		// let package_location_type = selector.data('package-location-type');
		// let package_location_id = selector.data('package-location-id');
		// let package_location_name = selector.data('package-location-name');
		let package_max_lesson = selector.data('package-max-lesson');
		if (package_id && status === "success") {
			let cart_item = {
				type: 'package_lesson',
				id: Date.now(),
				package_id: package_id,
				title: package_name,
				price: package_price,
				player: player,
				sport: sport,
				// package_category_ids: package_category_ids,
				// location_type: package_location_type,
				// location_id: package_location_id,
				// location_name: package_location_name,
				max_lesson: package_max_lesson,
				// booking_mode: booking_mode
			};
			let attached_lesson = 0;
			// let package_category_ids_arr = package_category_ids.split(',').map(x => +x);
			for (let i = 0; i < current_cart.length; i++) {
				if (current_cart[i].type == 'single_lesson' && !current_cart[i].cart_package_id) {
					let lesson_package_ids = current_cart[i].package_ids;
					let lesson_package_ids_arr = lesson_package_ids.split(',').map(x => +x);
					if (lesson_package_ids_arr.includes(parseInt(package_id))) {
						current_cart[i].cart_package_id = cart_item.id;
						attached_lesson++;
					}
				}
			}
			cart_item.attached_lesson = attached_lesson;
			current_cart.push(cart_item);
		}
	}
	console.log(current_cart);
	localStorage.setItem('itz_lesson_cart', JSON.stringify(current_cart));
	return status;
}

function itz_camp_get_cart_item() {
	let current_camp_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
	let current_location_cart = JSON.parse(localStorage.getItem("itz_location_cart"));
	let current_lesson_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
	let inserted_cart_row = "";
	let total = 0;
	let membership_quantity = 0;
	let camp_quantity = 0;
	let location_quantity = 0;
	let lesson_quantity = 0;
	let total_quantity = 0;
	let product_ids = [];

	let itz_monthly_membership_cart = localStorage.getItem("itz_monthly_membership_cart");
	let itz_monthly_membership_price = localStorage.getItem("itz_monthly_membership_price") ? parseFloat(localStorage.getItem("itz_monthly_membership_price")) : 40;
	if (itz_monthly_membership_cart == 'Yes') {
		let itz_monthly_membership_cart_price = itz_monthly_membership_price.toFixed(2);
		total += parseFloat(itz_monthly_membership_cart_price);
		membership_quantity++;
		inserted_cart_row += '<tr>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"><a href="#" class="itz_cart_remove itz-text-2xl" aria-label="Remove this item" data-id="monthly_membership">×</a></td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"></td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">Monthly Membership</td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + itz_monthly_membership_cart_price + '</td>' +
					// '<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">1</td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + itz_monthly_membership_cart_price + '</td>' +
				'</tr>';
	}

	let itz_monthly_membership = jQuery('#itz_monthly_membership').val();
	if (Array.isArray(current_camp_cart) && current_camp_cart) {
		for (let i = 0; i < current_camp_cart.length; i++) {
			product_ids.push(current_camp_cart[i].id);
			let subtotal = current_camp_cart[i].price * current_camp_cart[i].quantity;
			if (itz_monthly_membership_cart == 'Yes' || itz_monthly_membership == 'Yes') {
				subtotal = 0;
			}
			camp_quantity += current_camp_cart[i].quantity;
			total += subtotal;
			inserted_cart_row += '<tr>' +
				'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"><a href="#" class="itz_cart_remove itz-text-2xl" aria-label="Remove this item" data-id="' + current_camp_cart[i].id + '">×</a></td>' +
				'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"><img class="itz-w-32" src="' + current_camp_cart[i].image + '" style="aspect-ratio: 1; object-fit: cover;"></td>' +
				'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">' + current_camp_cart[i].name + '</td>' +
				'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + current_camp_cart[i].price + '</td>' +
				// '<td className="itz-p-4 itz-whitespace-nowrap"><input type="number" class="itz_camp_quantity itz-p-1 itz-w-14 itz-leading-8" id="quantity_' + current_camp_cart[i].id + '" step="1" min="1" max="' + current_camp_cart[i].stock + '" name="quantity" data-id="' + current_camp_cart[i].id + '" data-name="' + current_camp_cart[i].name + '" data-image="' + current_camp_cart[i].image + '" data-price="' + current_camp_cart[i].price + '" data-stock="' + current_camp_cart[i].stock + '" value="' + current_camp_cart[i].quantity + '" title="Qty" size="4" placeholder="" inputMode="numeric"></td>' +
				'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + subtotal + '</td>' +
				'</tr>';
		}
	}
	if (Array.isArray(current_location_cart) && current_location_cart) {
		for (let i = 0; i < current_location_cart.length; i++) {
			let subtotal = current_location_cart[i].price;
			location_quantity++;
			total += subtotal;
			inserted_cart_row += '<tr>' +
				'<td className="itz-p-4 itz-whitespace-nowrap"><a href="#" class="itz_cart_location_remove itz-text-2xl" aria-label="Remove this item" data-start="' + current_location_cart[i].start + '" data-range="' + current_location_cart[i].range + '" data-price="' + current_location_cart[i].price + '" data-lane="' + current_location_cart[i].lane + '" data-machine="' + current_location_cart[i].machine + '" data-mat="' + current_location_cart[i].mat + '" data-mound="' + current_location_cart[i].mound + '" data-hittrax="' + current_location_cart[i].hittrax + '">×</a></td>' +
				'<td className="itz-p-4 itz-whitespace-nowrap"> </td>' +
				'<td className="itz-p-4 itz-whitespace-nowrap">' + current_location_cart[i].title + ' (from ' + current_location_cart[i].start + ')</td>' +
				'<td className="itz-p-4 itz-whitespace-nowrap">$' + current_location_cart[i].price + '</td>' +
				// '<td className="itz-p-4 itz-whitespace-nowrap"> 1 </td>' +
				'<td className="itz-p-4 itz-whitespace-nowrap">$' + subtotal + '</td>' +
				'</tr>';
		}
	}
	if (Array.isArray(current_lesson_cart) && current_lesson_cart) {
		for (let i = 0; i < current_lesson_cart.length; i++) {
			let subtotal = parseFloat(parseFloat(current_lesson_cart[i].price).toFixed(2));
			if (current_lesson_cart[i].type == 'single_lesson' && current_lesson_cart[i].cart_package_id) {
				subtotal = 0;
			}
			lesson_quantity++;
			total += subtotal;
			if (current_lesson_cart[i].type == 'single_lesson') {
				inserted_cart_row += '<tr>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">' +
					'<a href="#" class="itz_cart_lesson_remove itz-text-2xl" aria-label="Remove this item" data-type="single_lesson" data-cart-package-id="' + current_lesson_cart[i].cart_package_id +
					'" data-start="' + current_lesson_cart[i].start +
					'" data-range="' + current_lesson_cart[i].range +
					'" data-price="' + subtotal +
					'" data-location-type="' + current_lesson_cart[i].location_type +
					'" data-lane="' + current_lesson_cart[i].lane +
					'" data-player="' + current_lesson_cart[i].player +
					'" data-session-type="' + current_lesson_cart[i].lesson +
					'">×</a></td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"> </td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">' + current_lesson_cart[i].title + ' (' + current_lesson_cart[i].start + ')</td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + subtotal.toFixed(2) + '</td>' +
					// '<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"> 1 </td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + subtotal.toFixed(2) + '</td>' +
					'</tr>';
			} else {
				inserted_cart_row += '<tr>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">' +
					'<a href="#" class="itz_cart_lesson_remove itz-text-2xl" aria-label="Remove this item" data-type="package_lesson" data-id="' + current_lesson_cart[i].id +
					'" data-package-id="' + current_lesson_cart[i].package_id +
					'" data-package-price="' + subtotal +
					'" data-player="' + current_lesson_cart[i].player +
					'">×</a></td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"> </td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">' + current_lesson_cart[i].title + '</td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + subtotal.toFixed(2) + '</td>' +
					// '<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap"> 1 </td>' +
					'<td class="itz-px-6 itz-py-4 itz-whitespace-nowrap">$' + subtotal.toFixed(2) + '</td>' +
					'</tr>';
			}
		}
	}

	// if (Array.isArray(current_camp_cart) && current_camp_cart.length > 0) {
	// 	inserted_cart_row += '<tr><td colSpan="6" class="itz-font-bold"><input type="text" class="itz-2-8 itz-w-40 itz-mr-5" id="itz_camp_cart_coupon" placeholder="Coupon Code"><a href="#" class="itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-2 itz-px-4 itz-rounded focus:itz-outline-none focus:itz-shadow-outline" id="itz_camp_cart_apply_coupon_btn">Apply Coupon</a></td></tr>';
	// }
	inserted_cart_row += '<tr><td colSpan="6" class="itz-text-right itz-font-bold" id="itz_camp_cart_subtotal">Subtotal: $' + total.toFixed(2) + '</td></tr>';
	inserted_cart_row += '<tr><td colSpan="6" class="itz-text-right itz-font-bold" id="itz_camp_cart_discounted_amount" style="display: none;"></td></tr>';
	inserted_cart_row += '<tr><td colSpan="6" class="itz-text-right itz-font-bold" id="itz_camp_cart_fee">Credit Card 3% Convenience Fee: $' + (total * 0.03).toFixed(2) + '</td></tr>';
	inserted_cart_row += '<tr><td colSpan="6" class="itz-text-right itz-font-bold" id="itz_camp_cart_total">Total: $' + (total * 1.03).toFixed(2) + '</td></tr>';
	total_quantity = camp_quantity + location_quantity + lesson_quantity + membership_quantity;
	updateCartCount(total_quantity);
	return {
		product_ids: product_ids,
		quantity: camp_quantity,
		total_quantity: total_quantity,
		total: total,
		cart_row: inserted_cart_row
	}
}

function itz_camp_insert_cart_item() {
	let cart_item = itz_camp_get_cart_item();
	jQuery('#itz_camp_cart_table tbody').html(cart_item.cart_row);
	if (cart_item.total) {
		jQuery('#itz_camp_cart_error').html("").hide();
		let current_lesson_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
		jQuery('#itz_camp_cart_lesson_package_note').addClass('itz-hidden');
		if (Array.isArray(current_lesson_cart) && current_lesson_cart) {
			for (let i = 0; i < current_lesson_cart.length; i++) {
				if (current_lesson_cart[i].type == 'package_lesson') {
					jQuery('#itz_camp_cart_lesson_package_note').removeClass('itz-hidden');
					break;
				}
			}
		}
		let itz_player_id = jQuery('#itz_player_id').val();
		let itz_submission_id = jQuery('#itz_submission_id').val();
		if (itz_player_id) {
			let contact_btn = "<a href='#' id='itz_lesson_result_contact_button' data-itz-player-id='" + itz_player_id + "' data-itz-submission-id='" + itz_submission_id + "'>CLICK HERE</a>";
			let itznj_contact_button = '<a href="/contact-us">CLICK HERE</a>';
			jQuery('#itz_camp_cart_lesson_want_to_contact_text').html("Not ready to make the purchase, " + contact_btn + " to have you're information sent to our team, " + itznj_contact_button + " to Text Us or call 973-355-7015, someone will get back to you right away.").show();
		}
	} else {
		let shop_url = "<a href='" + ajaxData.shop_url + "' class='itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-1 itz-px-2 itz-rounded focus:itz-outline-none focus:itz-shadow-outline'>Sign Up For A Clinic</a>";
		let rental_url = "<a href='" + ajaxData.rental_url + "' class='itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-1 itz-px-2 itz-rounded focus:itz-outline-none focus:itz-shadow-outline'>Book A Lane Rental</a>";
		let lesson_booking_url = "<a href='" + ajaxData.lesson_booking_url + "' class='itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-1 itz-px-2 itz-rounded focus:itz-outline-none focus:itz-shadow-outline'>Book A Lesson</a>";
		// if (booking_mode == 'test_v2') {
		// 	lesson_booking_url = "<a href='/lesson-booking-sep2025' class='itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-1 itz-px-2 itz-rounded focus:itz-outline-none focus:itz-shadow-outline'>Book A Lesson</a>";
		// 	jQuery('#itz_camp_cart_error').html("Your cart is empty. You can " + shop_url + " or " + lesson_booking_url).show();
		// } else {
			// jQuery('#itz_camp_cart_error').html("Your cart is empty. You can " + shop_url + " or " + rental_url + " or " + lesson_booking_url).show();
		// }
		jQuery('#itz_camp_cart_lesson_want_to_contact_text').html("").hide();
		// let itz_player_id = jQuery('#itz_player_id').val();
		// let itz_submission_id = jQuery('#itz_submission_id').val();
		// if (itz_player_id) {
		// 	let contact_btn = "<a href='#' id='itz_lesson_result_contact_button' class='itz-text-white itz-cursor-pointer itz-bg-red-500 hover:itz-bg-red-700 itz-text-white itz-font-bold itz-py-1 itz-px-2 itz-rounded focus:itz-outline-none focus:itz-shadow-outline' data-itz-player-id='" + itz_player_id + "' data-itz-submission-id='" + itz_submission_id + "'>Contact Us To Discuss Booking / Registration</a>";
		// 	jQuery('#itz_camp_cart_error').html("Your cart is empty. You can " + contact_btn).show();
		// }
	}
}
function itz_camp_checkout_players() {
	let current_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
	let inserted_players = "";
	if (Array.isArray(current_cart) && current_cart) {
		for (let i = 0; i < current_cart.length; i++) {
			inserted_players += '<div class="itz-block">' +
				'<strong>For ' + current_cart[i].name + '</strong>';
			for (let j = 1; j <= current_cart[i].quantity; j++) {
				if (j === 1) {
					inserted_players += '<div class="itz-grid itz-grid-cols-2 itz-gap-4">' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player First Name" name="itz_checkout_player' + current_cart[i].id + '][' + j + '][player_first_name]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_first_name" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player Last Name" name="itz_checkout_player' + current_cart[i].id + '][' + j + '][player_last_name]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_last_name" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player Age" name="itz_checkout_player' + current_cart[i].id + '][' + j + '][player_age]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_age" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<select class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_player' + current_cart[i].id + '][' + j + '][player_grade]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_grade" required>' +
						'<option value="">Player Grade</option>' +
						'<option value="K">K</option>' +
						'<option value="1">1</option>' +
						'<option value="2">2</option>' +
						'<option value="3">3</option>' +
						'<option value="4">4</option>' +
						'<option value="5">5</option>' +
						'<option value="6">6</option>' +
						'<option value="7">7</option>' +
						'<option value="8">8</option>' +
						'<option value="9">9</option>' +
						'<option value="10">10</option>' +
						'<option value="11">11</option>' +
						'<option value="12">12</option>' +
						'</select>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'</div>';
				} else {
					inserted_players += '<div class="itz-grid itz-grid-cols-2 itz-gap-4 itz-mt-8">' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player ' + j + ' First Name" name="itz_checkout_player[' + current_cart[i].id + '][' + j + '][player_first_name]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_first_name" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player ' + j + ' Last Name" name="itz_checkout_player[' + current_cart[i].id + '][' + j + '][player_last_name]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_last_name" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<input type="text" class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" placeholder="Player ' + j + ' Age" name="itz_checkout_player[' + current_cart[i].id + '][' + j + '][player_age]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_age" required>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'<div class="itz-flex itz-col-span-1">' +
						'<div class="itz-w-full">' +
						'<label class="itz-block">' +
						'<select class="itz-mt-1 itz-block itz-w-full itz-rounded-md itz-bg-gray-100 itz-border-transparent focus:itz-border-gray-500 focus:itz-bg-white focus:itz-ring-0" name="itz_checkout_player[' + current_cart[i].id + '][' + j + '][player_grade]"  id="itz_checkout_' + current_cart[i].id + '_' + j + '_player_grade" required>' +
						'<option value="">Player Grade</option>' +
						'<option value="K">K</option>' +
						'<option value="1">1</option>' +
						'<option value="2">2</option>' +
						'<option value="3">3</option>' +
						'<option value="4">4</option>' +
						'<option value="5">5</option>' +
						'<option value="6">6</option>' +
						'<option value="7">7</option>' +
						'<option value="8">8</option>' +
						'<option value="9">9</option>' +
						'<option value="10">10</option>' +
						'<option value="11">11</option>' +
						'<option value="12">12</option>' +
						'</select>' +
						'</label>' +
						'</div>' +
						'</div>' +
						'</div>';
				}
			}
			inserted_players += '</div>';
		}
	}
	if (inserted_players) {
		jQuery('#itz_camp_checkout_player_details_heading').show();
	} else {
		jQuery('#itz_camp_checkout_player_details_heading').hide();
	}
	jQuery('#itz_camp_checkout_player_details').html(inserted_players);
}
function itz_camp_update_discounted_price() {
	let itz_dest_order = JSON.parse(localStorage.getItem("itz_dest_order"));
	if (typeof itz_dest_order !== 'object' || !itz_dest_order) {
		itz_dest_order = {};
	}
	let order_id = "new_order"
	if (itz_dest_order.order_id) {
		order_id = itz_dest_order.order_id;
	}
	let coupon_code = "";
	if (itz_dest_order.coupon_code) {
		coupon_code = itz_dest_order.coupon_code;
	}
	if (jQuery('#itz_camp_cart_coupon').val()) {
		coupon_code = jQuery('#itz_camp_cart_coupon').val();
	}
	let current_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
	if (coupon_code && current_cart) {
		let ordering_products = [];
		for (let i = 0; i < current_cart.length; i++) {
			let single_product = {};
			single_product.id = current_cart[i].id;
			single_product.quantity = current_cart[i].quantity;
			ordering_products.push(single_product);
		}
		jQuery.ajax({
			type: "post",
			url: ajaxData.url,
			data: {
				action: "itz_update_dest_order",
				order_id: order_id,
				coupon_code: coupon_code,
				current_cart: ordering_products,
			}, beforeSend: function () {
				jQuery('#itz_camp_cart_loading').show();
			}, success: function (response) {
				jQuery('#itz_camp_cart_loading').hide();
				if (response.status === "success") {
					itz_dest_order.order_id = response.order_id;
					itz_dest_order.discounted_amount = response.discounted_amount;
					itz_dest_order.discounted_total = response.discounted_total;
					itz_dest_order.coupon_code = coupon_code;
					jQuery('#itz_camp_cart_discounted_amount').html('Discount: -$' + itz_dest_order.discounted_amount).show();
					jQuery('#itz_camp_cart_fee').html('Credit Card 3% Convenience Fee: $' + (itz_dest_order.discounted_total * 0.03).toFixed(2));
					jQuery('#itz_camp_cart_total').html('Total: $' + (itz_dest_order.discounted_total * 1.03).toFixed(2));
					jQuery('#itz_camp_cart_coupon').val(itz_dest_order.coupon_code);
				} else {
					itz_dest_order.discounted_amount = "";
					itz_dest_order.discounted_total = "";
					itz_dest_order.coupon_code = "";
					jQuery('#itz_camp_cart_discounted_amount').hide();
					Swal.fire({
						icon: 'error',
						title: "Oops!",
						html: response.message,
					});
				}
				localStorage.setItem('itz_dest_order', JSON.stringify(itz_dest_order));
			}
		});
	} else {
		jQuery('#itz_camp_cart_loading').hide();
	}
}

function itz_location_change_step(step) {
	let width = jQuery('.itz-step-current').width();
	jQuery('.itz-multi-step').width(width);
	jQuery('.itz-step-current').removeClass('itz-step-current').slideUp(400);
	setTimeout(function () {
		jQuery('.itz-step-' + step).addClass('itz-step-current').slideDown(400);
	}, 600);
}
(function ($) {
	itz_camp_get_cart_item();

	$('#itz_camp_add_to_cart_form').on('submit', function (e) {
		e.preventDefault();

		if ($('#itz_is_player_logged_in').val() !== 'Yes') {
			let login_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
				'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_login_error_message itz-hidden"></div>' +
				'<div style="margin-bottom: 15px;">' +
				'<label><strong>Username or E-mail *</strong></label>' +
				'<input type="text" name="itz_username_login" id="itz_username_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
				'</div>' +
				'<div style="margin-bottom: 15px;">' +
				'<label><strong>Password *</strong></label>' +
				'<input type="password" name="itz_password_login" id="itz_password_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
				'</div>' +
				'<div class="itz-text-center itz-mb-3">' +
				'<button id="itz_session_submit_login_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Login</button>' +
				'</div>' +
				'<p class="itz-text-center"><a href="#" id="itz_lost_password_btn">Lost your password?</a></p>' +
				'</div>';
			Swal.fire({
				title: "Login",
				html: login_form_html,
				showCloseButton: true,
				showConfirmButton: false,
				clickClose: false
			});

			$('body').on('click', '#itz_session_submit_login_btn', function (e) {
				e.preventDefault();
				let username = $('#itz_username_login').val();
				let password = $('#itz_password_login').val();
				$.ajax({
					cache: false,
					type: "post",
					url: ajaxData.url,
					data: {
						action: 'itz_growth_fitness_session_login',
						username: username,
						password: password
					}, beforeSend: function () {
						$("#loading-overlay").show();
					}, success: function (response) {
						if (response) {
							// console.log(response);
							if (response.status == 'success') {
								location.reload();
							} else {
								$('.itz_login_error_message').text(response.message);
								$('.itz_login_error_message').removeClass('itz-hidden');
							}
						}
						$("#loading-overlay").hide();
					}
				});
			});

			return false;
		}

		$('#itz_camp_add_to_cart_form button').attr('disabled', 'disabled').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  Loading...');
		let id = $('#itz_camp_product_id').val();
		let name = $('#itz_camp_product_name').val();
		let image = $('#itz_camp_product_image').val();
		let price = $('#itz_camp_product_price').val();
		let stock = $('#itz_camp_product_stock').val();
		let quantity = $('#itz_camp_product_quantity').val();
		let cart_update_status = itz_camp_update_cart('add', id, name, image, price, stock, quantity);
		if (cart_update_status === "success") {
			Swal.fire({
				icon: 'success',
				title: "Success!",
				text: "Product successfully added!",
				showCancelButton: true,
				showConfirmButton: true,
				confirmButtonText: 'Continue Shopping',
				cancelButtonText: "Close",
				closeOnConfirm: false,
				closeOnCancel: true,
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = 'https://growthfitnessllc.com/group-classes-2/';
				}
			});
			itz_camp_get_cart_item();
			$('#itz_camp_cart_added_product').text(name);
			$('#itz_camp_added_cart_message').addClass('show');
			setTimeout(function () { $('#itz_camp_added_cart_message').removeClass('show'); }, 5000);
		} else {
			Swal.fire({
				icon: 'error',
				title: "Oops!",
				html: "You can not add " + quantity + " more item(s) to the cart. The total will be higher than available stock. <br>Please check your cart again",
				showCancelButton: true,
				showConfirmButton: true,
				confirmButtonText: 'Continue Shopping',
				cancelButtonText: "Close",
				closeOnConfirm: false,
				closeOnCancel: true,
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = 'https://growthfitnessllc.com/group-classes-2/';
				}
			});

			itz_camp_get_cart_item();
		}
		$('#itz_camp_add_to_cart_form button').removeAttr('disabled').html('Add to cart');
		return false;
	});
	
	$('#itz_location_result_container').on('click', '.itz_location_lane_booking_item', function (e) {
		e.preventDefault();
		let $this = $(this);
		let status = itz_location_update_cart('add', $this);
		if (status === 'success') {
			$this.css('border', 'solid 2px #333');
			Swal.fire({
				icon: 'success',
				title: "Success!",
				text: "Lane Rental successfully added!",
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			});
		} else {
			Swal.fire({
				icon: 'error',
				title: "Oops!",
				html: "This Lane Rental is already existed in the cart. You cannot add it twice",
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			});
		}
		itz_camp_get_cart_item();
		return false;
	});
	if ($('#itz_camp_cart_form').length) {
		const params = new URLSearchParams(window.location.search);
		const package_id = params.get("add-package");
		if (package_id) {
			$.ajax({
				cache: false,
				type: "get",
				url: 'https://itz-academy.com/wp-json/itz-lesson/v1/lesson-packages',
				data: {
					package_ids: package_id,
					player_id: ''
				}, beforeSend: function () {
					$("#loading-overlay").show();
				}, success: function (response) {
					// console.log(response);
					if (response.length > 0) {
						let current_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
						if (!Array.isArray(current_cart)) {
							current_cart = [];
						}
						for (let i = 0; i < response.length; i++) {
							let add_lesson_button_text = 'Add ' + response[i].sport + ' Lessons';
							let add_lesson_button_link = '/' + response[i].sport.toLowerCase() + '-lessons-nj/';
							let package_in_cart = 'No';
							for (let k = 0; k < current_cart.length; k++) {
								if (current_cart[k].type == 'package_lesson' && current_cart[k].package_id == response[i].id) {
									package_in_cart = 'Yes';
									break;
								}
							}
							if (package_in_cart == 'No') {
								let cart_item = {
									type: 'package_lesson',
									id: Date.now(),
									package_id: response[i].id,
									title: response[i].name,
									price: response[i].price,
									player: '',
									sport: response[i].sport,
									package_category_ids: response[i].categories,
									location_type: response[i].location_type,
									location_id: response[i].location_id,
									location_name: response[i].location_name,
									max_lesson: response[i].max_lesson,
									booking_mode: 'test_v2'
								};
								let attached_lesson = 0;
								// let package_category_ids_arr = response[i].categories.split(',').map(x => +x);
								for (let j = 0; j < current_cart.length; j++) {
									if (current_cart[j].type == 'single_lesson' && !current_cart[j].cart_package_id) {
										let lesson_package_ids = current_cart[j].package_ids;
										let lesson_package_ids_arr = lesson_package_ids.split(',').map(x => +x);
										if (lesson_package_ids_arr.includes(parseInt(response[i].id))) {
											current_cart[j].cart_package_id = cart_item.id;
											attached_lesson++;
										}
									}
								}
								cart_item.attached_lesson = attached_lesson;
								current_cart.push(cart_item);
								localStorage.setItem('itz_lesson_cart', JSON.stringify(current_cart));
								Swal.fire({
									icon: 'success',
									title: "Package Added Successfully",
									html: 'The "' + response[i].name + '" package has been added successfully. This package is applicable to ' + response[i].location_name + ' location. Please add at least a lesson to the cart before checking out.',
									showDenyButton: false,
									showCloseButton: true,
									confirmButtonText: add_lesson_button_text,
								}).then((result) => {
									if (result.isConfirmed) {
										location.href = add_lesson_button_link;
									}
								});
							} else {
								Swal.fire({
									icon: 'warning',
									title: "Package is Already Existed",
									html: "This package is already existed in your cart. You cannot add a package twice in the same checkout.",
									showDenyButton: false,
									showCloseButton: true,
									confirmButtonText: add_lesson_button_text,
								}).then((result) => {
									if (result.isConfirmed) {
										location.href = add_lesson_button_link;
									}
								});
							}
						}
					}
					itz_camp_insert_cart_item();
					$("#loading-overlay").hide();
				}
			});
		} else {
			itz_camp_insert_cart_item();
		}

		// itz_camp_checkout_players();
		itz_camp_update_discounted_price();
		var card = new Card({
			form: '#itz_camp_checkout_form',
			container: '#itz_checkout_card',
			formSelectors: {
				numberInput: 'input#itz_checkout_card_number',
				expiryInput: 'input#itz_checkout_card_expiration',
				cvcInput: 'input#itz_checkout_card_cvv',
				nameInput: 'input#itz_checkout_first_name, input#itz_checkout_last_name'
			},
			placeholders: {
				number: '**** **** **** ****',
				expiry: '**/****',
				cvc: '***'
			}
		});
		//
		let current_camp_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
		let current_location_cart = JSON.parse(localStorage.getItem("itz_location_cart"));
		let current_lesson_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
		if (current_lesson_cart && !current_camp_cart && !current_location_cart) {
			$('.cash_check_containter').addClass('itz-hidden');
			$('.cash_check_containter').find('input').prop('required', false);
			$('.cash_check_containter').find('select').prop('required', false);
		}
		//
		$('#itz_camp_cart_table').on('click', '#itz_camp_cart_apply_coupon_btn', function (e) {
			e.preventDefault();
			itz_camp_update_discounted_price();
			return false;
		});

		$('#itz_camp_cart_table').on('click', '.itz_cart_location_remove', function (e) {
			e.preventDefault();
			let $this = $(this);
			itz_location_update_cart('remove', $this);
			$('#itz_camp_cart_loading').show();
			setTimeout(function () {
				itz_camp_insert_cart_item();
				itz_camp_update_discounted_price();
			}, 500);
			return false;
		});

		$('#itz_camp_cart_table').on('click', '.itz_cart_lesson_remove', function (e) {
			e.preventDefault();
			let $this = $(this);
			itz_lesson_update_cart('remove', $this);
			$('#itz_camp_cart_loading').show();
			setTimeout(function () {
				itz_camp_insert_cart_item();
				itz_camp_update_discounted_price();
			}, 500);
			return false;
		});

		$('#itz_camp_cart_table').on('click', '.itz_cart_remove', function (e) {
			e.preventDefault();
			let id = $(this).data('id');
			$('#itz_camp_cart_loading').show();
			if (id == 'monthly_membership') {
				localStorage.removeItem("itz_monthly_membership_cart");
				localStorage.removeItem("itz_monthly_membership_cart_price");
			} else {
				itz_camp_update_cart('remove', id);
			}
			setTimeout(function () {
				itz_camp_insert_cart_item();
				// itz_camp_checkout_players();
				itz_camp_update_discounted_price();
			}, 500);
			return false;
		});
		$('#itz_camp_cart_table').on('change', '.itz_camp_quantity', function (e) {
			e.preventDefault();
			let id = $(this).data('id');
			let name = $(this).data('name');
			let image = $(this).data('image');
			let price = $(this).data('price');
			let stock = $(this).data('stock');
			let quantity = $(this).val();
			$('#itz_camp_cart_loading').show();
			itz_camp_update_cart('replace', id, name, image, price, stock, quantity);
			setTimeout(function () {
				itz_camp_insert_cart_item();
				// itz_camp_checkout_players();
				itz_camp_update_discounted_price();
			}, 500);
			return false;
		});

		$('#itz_checkout_payment_method').on('change', function (e) {
			if ($('#itz_checkout_payment_method').val() === "cash_check") {
				$('.credit_card_container').addClass('itz-hidden');
				$('.credit_card_container').find('input').prop('required', false);
				if (current_lesson_cart && !current_camp_cart && !current_location_cart) {
					$('.cash_check_containter').addClass('itz-hidden');
					$('.cash_check_containter').find('input').prop('required', false);
					$('.cash_check_containter').find('select').prop('required', false);
				}
			} else {
				$('.credit_card_container').removeClass('itz-hidden');
				$('.credit_card_container').find('input').prop('required', true);
				$('.cash_check_containter').removeClass('itz-hidden');
				$('.cash_check_containter').find('input').prop('required', true);
				$('.cash_check_containter').find('select').prop('required', true);
			}
		});

		$('#itz_checkout_payment_method').val('credit_card').trigger('change');
		$('#itz_checkout_payment_method').parents('label.itz-block').addClass('itz-hidden');

		$('#itz_camp_checkout_form').on('submit', function (e) {
			e.preventDefault();
			let player_id = $('#itz_player_id').val();
			let has_active_monthly_membership = $('#itz_monthly_membership').val();
			let itz_monthly_membership_cart = localStorage.getItem("itz_monthly_membership_cart");
			let current_camp_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
			let current_lesson_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));

			let ordering_products = [];
			if (!Array.isArray(current_camp_cart)) {
				current_camp_cart = []
			}

			for (let i = 0; i < current_camp_cart.length; i++) {
				let single_product = {};
				single_product.id = current_camp_cart[i].id;
				single_product.quantity = 1;
				ordering_products.push(single_product);
			}

			if (!Array.isArray(current_lesson_cart)) {
				current_lesson_cart = [];
			}

			// let data = {
			// 	action: "itz_checkout_process",
			// 	payment_method: $('#itz_checkout_payment_method').val(),
			// 	player_id: player_id,
			// 	first_name: $('#itz_checkout_first_name').val(),
			// 	last_name: $('#itz_checkout_last_name').val(),
			// 	address: $('#itz_checkout_address').val(),
			// 	city: $('#itz_checkout_city').val(),
			// 	state: $('#itz_checkout_state').val(),
			// 	zip_code: $('#itz_checkout_zip_code').val(),
			// 	phone: $('#itz_checkout_phone').val(),
			// 	email: $('#itz_checkout_email').val(),
			// 	card_number: $('#itz_checkout_card_number').val(),
			// 	card_expiration: $('#itz_checkout_card_expiration').val(),
			// 	card_year: $('#card_year').val(),
			// 	card_cvv: $('#itz_checkout_card_cvv').val(),
			// 	has_active_monthly_membership: has_active_monthly_membership,
			// 	itz_monthly_membership_cart: itz_monthly_membership_cart,
			// 	ordering_products: ordering_products,
			// 	renting_lessons: current_lesson_cart
			// };
			// console.log(data);
			// return false;

			if (current_lesson_cart.length > 0 || current_camp_cart.length > 0 || itz_monthly_membership_cart == 'Yes') {
				let player_id = $('#itz_player_id').val();
				let package_no_lesson = 'No';
				let package_no_lesson_title = '';
				let add_lesson_button_text = '';
				let add_lesson_button_link = '';
				if (current_lesson_cart.length > 0) {
					booking_type = "lesson";
					for (let i = 0; i < current_lesson_cart.length; i++) {
						if (current_lesson_cart[i].type == 'package_lesson') {
							let package_has_lesson = 'No';
							for (let k = 0; k < current_lesson_cart.length; k++) {
								if (current_lesson_cart[k].type == 'single_lesson' && current_lesson_cart[k].cart_package_id == current_lesson_cart[i].id) {
									package_has_lesson = 'Yes';
									break;
								}
							}
							if (package_has_lesson == 'No') {
								package_no_lesson = 'Yes';
								package_no_lesson_title = current_lesson_cart[i].title;
								add_lesson_button_text = 'Add ' + current_lesson_cart[i].sport + ' Session';
								add_lesson_button_link = '/direct-booking/';
								break;
							}
						}
					}
				}
				if (package_no_lesson == 'Yes') {
					Swal.fire({
						icon: 'warning',
						title: "Package Has No Sessions",
						html: 'Package "' + package_no_lesson_title + '" has no sessions in your cart. Please add at least a session to the cart before checking out.',
						showDenyButton: false,
						showCloseButton: true,
						confirmButtonText: add_lesson_button_text,
					}).then((result) => {
						if (result.isConfirmed) {
							location.href = add_lesson_button_link;
						}
					});
				} else {
					$.ajax({
						type: "post",
						url: ajaxData.url,
						data: {
							action: "itz_checkout_process",
							payment_method: $('#itz_checkout_payment_method').val(),
							player_id: player_id,
							first_name: $('#itz_checkout_first_name').val(),
							last_name: $('#itz_checkout_last_name').val(),
							address: $('#itz_checkout_address').val(),
							city: $('#itz_checkout_city').val(),
							state: $('#itz_checkout_state').val(),
							zip_code: $('#itz_checkout_zip_code').val(),
							phone: $('#itz_checkout_phone').val(),
							email: $('#itz_checkout_email').val(),
							card_number: $('#itz_checkout_card_number').val(),
							card_expiration: $('#itz_checkout_card_expiration').val(),
							card_year: $('#card_year').val(),
							card_cvv: $('#itz_checkout_card_cvv').val(),
							has_active_monthly_membership: has_active_monthly_membership,
							itz_monthly_membership_cart: itz_monthly_membership_cart,
							ordering_products: ordering_products,
							renting_lessons: current_lesson_cart
						}, beforeSend: function () {
							$('#itz_camp_checkout_form button').attr('disabled', 'disabled').html('<div class="itz-animate-spin itz-rounded-full itz-h-4 itz-w-4 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-white itz-inline-block itz-mr-1"></div>  Loading...');
							$('#itz_camp_cart_loading').show();
						}, success: function (response) {
							let message = "";
							if (response.message) {
								response.message.forEach(loopMessageArray);
							} else {
								message = "There is something wrong. Please contact Administrator"
							}
							function loopMessageArray(value, index, array) {
								message += "<p>" + value + "</p>";
							}
							if (response.status === "success") {
								Swal.fire({
									icon: 'success',
									title: "Successfully Ordered!",
									html: message,
									showCancelButton: true,
									showConfirmButton: false,
									confirmButtonText: 'Continue Shopping',
									cancelButtonText: "Ok",
									closeOnConfirm: false,
									closeOnCancel: true,
								}).then((result) => {
									if (result.isConfirmed) {
										window.location.href = 'https://growthfitnessllc.com/direct-booking/';
									}
								});
								$('#itz_camp_checkout_form').trigger('reset');
								localStorage.removeItem('itz_monthly_membership_cart');
								localStorage.removeItem('itz_monthly_membership_cart_price');
								localStorage.removeItem('itz_camp_cart');
								localStorage.removeItem('itz_location_cart');
								localStorage.removeItem('itz_lesson_cart');
								localStorage.removeItem('itz_dest_order');
								itz_camp_insert_cart_item();
							} else {
								Swal.fire({
									icon: 'error',
									title: "Oops!",
									html: message,
								});
							}
							$('#itz_camp_checkout_form button').removeAttr('disabled').html('Checkout');
							$('#itz_camp_cart_loading').hide();
							return false;
						}
					});
					// $.ajax({
					// 	type: "post",
					// 	url: "https://itz-academy.com/wp-json/itz-academy/v1/check-waiver-form",
					// 	data: {
					// 		address: $('#itz_checkout_address').val(),
					// 		city: $('#itz_checkout_city').val(),
					// 		state: $('#itz_checkout_state').val(),
					// 		zip_code: $('#itz_checkout_zip_code').val(),
					// 		phone: $('#itz_checkout_phone').val(),
					// 		email: $('#itz_checkout_email').val(),
					// 		user_id: user_id,
					// 		booking_type: booking_type
					// 	}, beforeSend: function () {
					// 		$('#itz_camp_checkout_form button').attr('disabled', 'disabled').html('<div class="itz-animate-spin itz-rounded-full itz-h-4 itz-w-4 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-white itz-inline-block itz-mr-1"></div>  Loading...');
					// 		$('#itz_camp_cart_loading').show();
					// 	}, success: function (response) {
					// 		$('#itz_camp_checkout_form button').removeAttr('disabled').html('Checkout');
					// 		$('#itz_camp_cart_loading').hide();
					// 		if (response.has_waiver == 'no') {
					// 			Swal.fire({
					// 				html: response.waiver_form_template,
					// 				showCancelButton: false,
					// 				showConfirmButton: false,
					// 				allowOutsideClick: false,
					// 				allowEscapeKey: false,
					// 				width: '75%'
					// 			});
					// 		} else {
					// 			$.ajax({
					// 				type: "post",
					// 				url: ajaxData.url,
					// 				data: {
					// 					action: "itz_checkout_process",
					// 					payment_method: $('#itz_checkout_payment_method').val(),
					// 					first_name: $('#itz_checkout_first_name').val(),
					// 					last_name: $('#itz_checkout_last_name').val(),
					// 					address: $('#itz_checkout_address').val(),
					// 					city: $('#itz_checkout_city').val(),
					// 					state: $('#itz_checkout_state').val(),
					// 					zip_code: $('#itz_checkout_zip_code').val(),
					// 					phone: $('#itz_checkout_phone').val(),
					// 					email: $('#itz_checkout_email').val(),
					// 					card_number: $('#itz_checkout_card_number').val(),
					// 					card_expiration: $('#itz_checkout_card_expiration').val(),
					// 					card_year: $('#card_year').val(),
					// 					card_cvv: $('#itz_checkout_card_cvv').val(),
					// 					renting_lessons: current_lesson_cart,
					// 					waiver_form_file: response.waiver_form_file
					// 				}, beforeSend: function () {
					// 					$('#itz_camp_checkout_form button').attr('disabled', 'disabled').html('<div class="itz-animate-spin itz-rounded-full itz-h-4 itz-w-4 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-white itz-inline-block itz-mr-1"></div>  Loading...');
					// 					$('#itz_camp_cart_loading').show();
					// 				}, success: function (response) {
					// 					let message = "";
					// 					if (response.message) {
					// 						response.message.forEach(loopMessageArray);
					// 					} else {
					// 						message = "There is something wrong. Please contact Administrator"
					// 					}
					// 					function loopMessageArray(value, index, array) {
					// 						message += "<p>" + value + "</p>";
					// 					}
					// 					if (response.status === "success") {
					// 						Swal.fire({
					// 							icon: 'success',
					// 							title: "Successfully Ordered!",
					// 							html: message,
					// 							showCancelButton: true,
					// 							showConfirmButton: true,
					// 							confirmButtonText: 'Continue Shopping',
					// 							cancelButtonText: "Close",
					// 							closeOnConfirm: false,
					// 							closeOnCancel: true,
					// 						}).then((result) => {
					// 							if (result.isConfirmed) {
					// 								window.location.href = 'https://growthfitnessllc.com/direct-booking/';
					// 							}
					// 						});
					// 						$('#itz_camp_checkout_form').trigger('reset');
					// 						localStorage.removeItem('itz_camp_cart');
					// 						localStorage.removeItem('itz_location_cart');
					// 						localStorage.removeItem('itz_lesson_cart');
					// 						localStorage.removeItem('itz_dest_order');
					// 						itz_camp_insert_cart_item();
					// 					} else {
					// 						Swal.fire({
					// 							icon: 'error',
					// 							title: "Oops!",
					// 							html: message,
					// 						});
					// 					}
					// 					$('#itz_camp_checkout_form button').removeAttr('disabled').html('Checkout');
					// 					$('#itz_camp_cart_loading').hide();
					// 					return false;
					// 				}
					// 			});
					// 		}
					// 	}
					// });
				}
			}
			return false;
		});
	}
	if ($('#camp_clinic_filter_form').length) {
		var dateToday = new Date();
		$('#itz_camp_clinic_from, #itz_camp_clinic_to').datepicker({ dateFormat: 'mm/dd/yy', minDate: dateToday, });
	}
	if ($('#itz_location_search_form').length) {
		var dateToday = new Date();
		$('#itz_location_search_date').datepicker({ dateFormat: 'mm/dd/yy', minDate: dateToday, firstDay: 1 });
		$('#itz_location_search_time, #itz_location_search_end_time').timepicker({
			timeFormat: 'h:mm p',
			interval: 30,
			minTime: '8',
			maxTime: '10:00pm',
			zindex: 123050,
			dynamic: false,
			dropdown: true,
			scrollbar: true
		});
		// 
		$('#itz_location_search_recurring_dates').multiDatesPicker({
			dateFormat: "yy-mm-dd",
			separator: ", ",
			firstDay: 1
		});
		//
		$('#itz_location_search_date').on('change', function (e) {
			if ($(this).val()) {
				itz_location_change_step(2);
			} else {
				itz_location_change_step(1);
			}
		});
		$('#itz_location_search_duration_type').on('change', function (e) {
			if ($(this).val()) {
				itz_location_change_step(3);
			}
		});
		$('#itz_location_search_time, #itz_location_search_time_range, #itz_location_search_location').on('change', function (e) {
			if ($('#itz_location_search_time').val() && $('#itz_location_search_time_range').val() && $('#itz_location_search_location').val()) {
				itz_location_change_step(4);
			}
		});
		$('#itz_location_search_sport, #itz_location_search_type').on('change', function (e) {
			if ($('#itz_location_search_sport').val() && $('#itz_location_search_type').val()) {
				itz_location_change_step(5);
			}
		});
		$('#itz_location_search_form').on('submit', function (e) {
			e.preventDefault();
			itz_location_change_step(6);
			let facility_checkboxes = $('input[name="itz_location_search_resource[]"]');
			let facilities = facility_checkboxes.filter(":checked").map(function () {
				return this.value;
			}).get();
			$.ajax({
				cache: false,
				type: "get",
				url: 'https://itz-academy.com/wp-json/itz-location/v1/availability',
				data: {
					date: $('#itz_location_search_date').val(),
					duration_type: $('#itz_location_search_duration_type').val(),
					time: $('#itz_location_search_time').val(),
					end_time: $('#itz_location_search_end_time').val(),
					time_range: $('#itz_location_search_time_range').val(),
					sport: $('#itz_location_search_sport').val(),
					location_id: $('#itz_location_search_location').val(),
					type: $('#itz_location_search_type').val(),
					facilities: facilities,
					add_recurring_dates: $('#itz_location_search_add_recurring_dates').val(),
					recurring_dates: $('#itz_location_search_recurring_dates').val()
				}, beforeSend: function () {
					$('#itz_location_search_loading').show();
				}, success: function (response) {
					if (response.status === 'success') {
						// console.log(response);
						let html = "";
						if (response.lanes) {
							if (response.recurring == 'Yes') {
								for (var i = 0; i < response.dates.length; i++) {
									html += "<h4 style='grid-column: span 3/span 3 !important; margin-top: 20px;'>Lane(s) Available on " + response.dates[i] + "</h4>";
									let count_date = 0;
									$.each(response.lanes, function (index, lane) {
										if (lane.date == response.dates[i]) {
											html += "<a class='itz_location_lane_booking_item itz-flex itz-col-span-1 itz-p-2' style='border: 3px solid #e10726;' href='#' data-start='" + lane.start + "' data-range='" + response.range + "' data-lane='" + lane.lane_id + "' data-machine='" + lane.machine_id + "' data-mat='" + lane.mat_id + "' data-mound='" + lane.mound_id + "' data-hittrax='" + lane.hittrax_id + "' data-title='" + lane.title + "' data-price='" + lane.price + "'><span>" + lane.short_title + " @ " + lane.short_start + "</span></a>";
											count_date++;
										}
									});
									if (count_date == 0) {
										html += "<p>No lane available in this time</p>";
									}
								}
							} else {
								$.each(response.lanes, function (index, lane) {
									html += "<a class='itz_location_lane_booking_item itz-flex itz-col-span-1 itz-p-2' style='border: 3px solid #e10726;' href='#' data-start='" + lane.start + "' data-range='" + response.range + "' data-lane='" + lane.lane_id + "' data-machine='" + lane.machine_id + "' data-mat='" + lane.mat_id + "' data-mound='" + lane.mound_id + "' data-hittrax='" + lane.hittrax_id + "' data-title='" + lane.title + "' data-price='" + lane.price + "'><span>" + lane.short_title + " @ " + lane.short_start + "</span></a>";
								});
							}
						}
						$('#itz_location_result_container').html(html);
						if ($(window).width() >= 768) {
							$("html, body").animate({ scrollTop: 0 }, 350);
						}
					} else {
						if (response.error) {
							if (response.error.includes('There is no Lane/Turf available')) {
								Swal.fire({
									icon: 'error',
									title: "Sorry",
									html: "There is no lane available during the time(s) you've selected",
									showDenyButton: true,
									showCloseButton: true,
									confirmButtonText: `Start Over`,
								}).then((result) => {
									if (result.isConfirmed) {
										$('#itz_location_search_form').trigger('reset');
										$('#itz_location_search_add_recurring_dates').val('No').trigger('change');
										$('#itz_location_search_recurring_dates').multiDatesPicker('resetDates');
										itz_location_change_step(1);
									}
								});
							} else {
								Swal.fire({
									icon: 'error',
									title: "Oops!",
									html: response.error,
								});
							}
						}
						$('#itz_location_result_container').html('');
					}
					$('#itz_location_search_loading').hide();
				}
			});
			return false;
		});
		$('#itz_location_reset_form_btn').on('click', function (e) {
			e.preventDefault();
			$('#itz_location_search_form').trigger('reset');
			$('#itz_location_search_add_recurring_dates').val('No').trigger('change');
			$('#itz_location_search_recurring_dates').multiDatesPicker('resetDates');
			itz_location_change_step(1);
			return false;
		});
		$('#itz_location_search_type, #itz_location_search_sport').on('change', function () {
			let lesson_type = $('#itz_location_search_type').val();
			let sport = $('#itz_location_search_sport').val();
			if (lesson_type) {
				$('#itz_location_search_resource_list').removeClass('itz-hidden');
				if (lesson_type === "Hitting") {
					$('#itz_location_search_hittrax').prop('checked', false).parent('label').removeClass('itz-hidden');
					$('#itz_location_search_pitching_machine').prop('checked', false).parent('label').removeClass('itz-hidden');
					$('#itz_location_search_pitching_mat').prop('checked', false).parent('label').addClass('itz-hidden');
					$('#itz_location_search_pitching_mound').prop('checked', false).parent('label').addClass('itz-hidden');
				} else {
					$('#itz_location_search_hittrax').prop('checked', false).parent('label').addClass('itz-hidden');
					$('#itz_location_search_pitching_machine').prop('checked', false).parent('label').addClass('itz-hidden');
					if (sport) {
						if (sport === "Baseball") {
							$('#itz_location_search_pitching_mat').prop('checked', false).parent('label').addClass('itz-hidden');
							$('#itz_location_search_pitching_mound').prop('checked', false).parent('label').removeClass('itz-hidden');
						} else {
							$('#itz_location_search_pitching_mat').prop('checked', false).parent('label').removeClass('itz-hidden');
							$('#itz_location_search_pitching_mound').prop('checked', false).parent('label').addClass('itz-hidden');
						}
					} else {
						$('#itz_location_search_pitching_mat').prop('checked', false).parent('label').addClass('itz-hidden');
						$('#itz_location_search_pitching_mound').prop('checked', false).parent('label').addClass('itz-hidden');
					}
				}
			} else {
				$('#itz_location_search_resource_list').addClass('itz-hidden');
				$('#itz_location_search_hittrax').prop('checked', false).parent('label').addClass('itz-hidden');
				$('#itz_location_search_pitching_machine').prop('checked', false).parent('label').addClass('itz-hidden');
				$('#itz_location_search_pitching_mat').prop('checked', false).parent('label').addClass('itz-hidden');
				$('#itz_location_search_pitching_mound').prop('checked', false).parent('label').addClass('itz-hidden');
			}
		});

		$('#itz_location_search_duration_type').on('change', function () {
			if ($(this).val() === "in_range") {
				$('#itz_location_search_end_time_container').removeClass('itz-hidden');
				$('#itz_location_search_end_time').val('');
				$('#itz_location_search_end_time').prop('required', true);
			} else {
				$('#itz_location_search_end_time_container').addClass('itz-hidden');
				$('#itz_location_search_end_time').prop('required', false);
			}
		});
		$('#itz_location_search_time_range').on('change', function () {
			let time_range = $(this).val();
			if (time_range) {
				if (time_range === "1800") {
					$('#itz_location_search_hittrax_price').text('(+$25)');
				} else {
					$('#itz_location_search_hittrax_price').text('(+$55)');
				}
			} else {
				$('#itz_location_search_hittrax_price').text('');
			}
		});
		$('#itz_location_search_add_recurring_dates').on('change', function () {
			if ($(this).val() === "Yes") {
				$('#itz_location_search_recurring_dates_container').removeClass('itz-hidden');
				$('#itz_location_search_recurring_dates').val('');
				$('#itz_location_search_recurring_dates').prop('required', true);
			} else {
				$('#itz_location_search_recurring_dates_container').addClass('itz-hidden');
				$('#itz_location_search_recurring_dates').prop('required', false);
			}
		});
	}

	// Parent Lesson Booking
	if ($('#itz_lesson_search_form').length) {
		var dateToday = new Date();
		$('#itz_lesson_search_date').datepicker({ dateFormat: 'mm/dd/yy', minDate: dateToday, firstDay: 1 });
		$('#itz_lesson_search_time, #itz_lesson_search_end_time').timepicker({
			timeFormat: 'h:mm p',
			interval: 30,
			minTime: '8',
			maxTime: '10:00pm',
			zindex: 123050,
			dynamic: false,
			dropdown: true,
			scrollbar: true,
			change: function () {
				if (($('#itz_lesson_search_time').val() && $('#itz_lesson_search_duration_type').val() == 'specific') ||
					($('#itz_lesson_search_time').val() && $('#itz_lesson_search_end_time').val() && $('#itz_lesson_search_duration_type').val() == 'in_range')) {
					if (!$('#itz_lesson_booking_wrapper').length) {
						itz_location_change_step(4);
					}
				}
			}
		});
		$('#itz_lesson_search_date').on('change', function (e) {
			if ($(this).val()) {
				itz_location_change_step(2);
			} else {
				itz_location_change_step(1);
			}
		});
		$('#itz_lesson_search_duration_type').on('change', function (e) {
			if ($(this).val()) {
				itz_location_change_step(3);
			}
		});
		$('#itz_lesson_search_sport, #itz_lesson_search_type').on('change', function (e) {
			if ($('#itz_lesson_search_sport').val() && $('#itz_lesson_search_type').val()) {
				$.ajax({
					cache: false,
					type: "get",
					url: 'https://itz-academy.com/wp-json/itz-lesson/v1/instructors',
					data: {
						sport: $('#itz_lesson_search_sport').val(),
						type: $('#itz_lesson_search_type').val()
					}, success: function (response) {
						let html = '<option value="">Select</option>';
						if (response) {
							for (let i = 0; i < response.length; i++) {
								html += '<option value="' + response[i].id + '">' + response[i].name + '</option>'
							}
						}
						$('#itz_lesson_search_coach').html(html);
					}
				});
				itz_location_change_step(5);
			}
		});
		$('#itz_lesson_search_duration_type').on('change', function () {
			if ($(this).val() === "in_range") {
				$('#itz_lesson_search_end_time_container').removeClass('itz-hidden');
				$('#itz_lesson_search_end_time').val('');
				$('#itz_lesson_search_end_time').prop('required', true);
			} else {
				$('#itz_lesson_search_end_time_container').addClass('itz-hidden');
				$('#itz_lesson_search_end_time').prop('required', false);
			}
		});
		$('#itz_lesson_search_form').on('submit', function (e) {
			e.preventDefault();
			itz_location_change_step(6);

			// Testing
			let mode = 'live';
			if ($('#itz_lesson_booking_wrapper').length) {
				mode = 'testing';
			}
			//

			$.ajax({
				cache: false,
				type: "get",
				url: 'https://itz-academy.com/wp-json/itz-lesson/v1/availability',
				data: {
					player: localStorage.getItem('itz_user_id'),
					date: $('#itz_lesson_search_date').val(),
					duration_type: $('#itz_lesson_search_duration_type').val(),
					time: $('#itz_lesson_search_time').val(),
					end_time: $('#itz_lesson_search_end_time').val(),
					sport: $('#itz_lesson_search_sport').val(),
					type: $('#itz_lesson_search_type').val(),
					coach: $('#itz_lesson_search_coach').val()
				}, beforeSend: function () {
					$('#itz_location_search_loading').show();
				}, success: function (response) {
					// console.log(response);
					if (response.status === 'success') {
						// console.log(response);
						$('#itz_lesson_result_name').html('<strong>' + response.lesson_name + '</strong>');
						let html = "";
						if (response.lanes) {
							$.each(response.lanes, function (index, lane) {
								html += "<a class='itz_lesson_booking_item itz-flex itz-col-span-1 itz-p-2' style='border: 3px solid #e10726;' href='#' data-start='" +
									lane.start +
									"' data-range='" + response.range +
									"' data-sport='" + response.sport +
									"' data-lane='" + lane.lane_id +
									"' data-player='" + response.player +
									"' data-coach='" + lane.instructor_id +
									"' data-lesson-type='" + response.lesson_type +
									"' data-lesson-price='" + response.lesson_price +
									"' data-package-booking-id='" + response.package_booking_id +
									"' data-title='" + lane.title +
									"' data-package-ids='" + response.package_ids +
									"' data-lesson-category='" + response.lesson_category +
									"' data-booking-mode='" + mode +
									"'><span>" + lane.short_start + " - " + lane.short_end + " w/ " + lane.instructor + "</span></a>";
							});
						}
						$('#itz_lesson_result_container').html(html);
						if ($(window).width() >= 768) {
							$("html, body").animate({ scrollTop: 0 }, 350);
						}
					} else {
						if (response.html) {
							Swal.fire({
								title: "",
								html: response.html,
								showCloseButton: true,
								showCancelButton: false,
								showConfirmButton: false
							});
						} else {
							if (response.error) {
								if (response.error.includes('There is no Lane/Turf available')) {
									Swal.fire({
										icon: 'error',
										title: "Sorry",
										html: "The instructor(s) you chose are not available during the time(s) you've selected",
										showDenyButton: true,
										showCloseButton: true,
										confirmButtonText: `Start Over`,
									}).then((result) => {
										if (result.isConfirmed) {
											$('#itz_lesson_search_form').trigger('reset');
											itz_location_change_step(1);
										}
									});
								} else {
									Swal.fire({
										icon: 'error',
										title: "Oops!",
										html: response.error,
									});
								}
							}
						}
						$('#itz_lesson_result_container').html('');
					}
					$('#itz_location_search_loading').hide();
				}
			});
			return false;
		});
		$('#itz_lesson_reset_form_btn').on('click', function (e) {
			e.preventDefault();
			$('#itz_lesson_search_form').trigger('reset');
			itz_location_change_step(1);

			if ($('#itz_lesson_booking_wrapper').length) {
				$('.itz-lesson-booking-coach-list').removeClass('itz-hidden');
				$('.itz-lesson-booking-coach-item').removeClass('itz-hidden');
				$('.itz-lesson-booking-coach-info').removeClass('itz-hidden');
				$('.itz-lesson-booking-coach-lesson-list').addClass('itz-hidden');
				$('#itz_lesson_search_form').addClass('itz-hidden');
				$("html, body").animate({ scrollTop: 0 }, "slow");
			}

			return false;
		});
	}

	$('body').on('click', '#itz_submit_login_btn', function (e) {
		e.preventDefault();
		let user_name = $('#itz_username_login').val();
		let password = $('#itz_password_login').val();
		$.ajax({
			cache: false,
			type: "post",
			url: 'https://itz-academy.com/wp-json/itz-academy/v1/login',
			data: {
				user_name: user_name,
				password: password
			}, beforeSend: function () {
				$("#loading-overlay").show();
			}, success: function (response) {
				if (response) {
					// console.log(response);
					if (response.status == 'success') {
						localStorage.setItem('itz_user_id', response.user_id);
						localStorage.setItem('itz_child_ids', response.child_ids);
						localStorage.setItem('itz_child_names', response.child_names);
						Swal.fire({
							icon: "success",
							title: "Success!",
							text: 'Login successfully. You can continue booking lessons with your logged account.',
						});
						$('#itz_lesson_search_form').submit();
						$('#waf_itz_lesson_search_form').submit();
					} else {
						$('.itz_login_error_message').text(response.message);
						$('.itz_login_error_message').removeClass('itz-hidden');
					}
				}
				$("#loading-overlay").hide();
			}
		});
	});

	$('body').on('click', '.swal2-choose-player-btn', function (e) {
		e.preventDefault();
		Swal.close();
		let player_id = $(this).data('player-id');
		localStorage.setItem('itz_user_id', player_id);
		$('#itz_lesson_search_form').submit();
	});

	$('body').on('click', '.swal2-buy-single-lesson-btn', function (e) {
		e.preventDefault();
		$this = $(this);
		let status = itz_lesson_update_cart('add_lesson', $this);
		if (status === "success") {
			Swal.fire({
				icon: "success",
				title: "Success!",
				text: "Session successfully added!",
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			});
		} else {
			Swal.fire({
				icon: "error",
				title: "Oops!",
				html: "This Session is already existed in the cart. You cannot add it twice",
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			});
		}
		itz_camp_get_cart_item();
	});

	$('body').on('click', '.swal2-book-growth-consultation-session-btn', function (e) {
		e.preventDefault();
		$this = $(this);
		$.ajax({
			cache: false,
			type: "post",
			url: 'https://itz-academy.com/wp-json/itz-lesson/v1/book-growth-consultation-session',
			data: {
				player_id: $this.data('player'),
				start_time: $this.data('start'),
				time_range: $this.data('range')
			}, beforeSend: function () {
				$("#loading-overlay").show();
			}, success: function (response) {
				if (response) {
					if (response.status == "success") {
						$('#itz_growth_fitness_session_result_wrapper').addClass('itz-hidden');
						$('#waf_itz_growth_fitness_session_search_form_wrapper').removeClass('itz-hidden');
						$('#itz_session_result_container').html('');
						$("html, body").animate({ scrollTop: 0 }, "slow");
						Swal.fire({
							icon: "success",
							title: "Success!",
							text: "Session successfully booked!",
						});
					} else {
						Swal.fire({
							icon: "error",
							title: "Oops!",
							html: "Something went wrong. Please try again later or contact Administrator",
						});
					}
				}
				$("#loading-overlay").hide();
			}
		});
	});

	$('body').on('click', '.swal2-buy-lesson-package-btn', function (e) {
		e.preventDefault();
		$this = $(this);
		let status = itz_lesson_update_cart("add_package", $this);
		if (status === "success") {
			Swal.fire({
				icon: "success",
				title: "Success!",
				// text: "Lesson Package & Single Lesson successfully added!",
				text: "Lesson Package added!",
				confirmButtonText: `View Cart`,
				// footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
				footer: '<a href="#" id="closeSwalButton">Continue Shopping</a>',
				didOpen: () => {
					const closeButton = document.getElementById('closeSwalButton');
					if (closeButton) {
						closeButton.addEventListener('click', () => {
							Swal.close();
						});
					}
				}
			}).then((result) => {
				if (result.isConfirmed) {
					location.href = ajaxData.cart_url;
				}
			});
		} else {
			Swal.fire({
				icon: "error",
				title: "Oops!",
				html: "This Lesson Package or Single Lesson is already existed in the cart. You cannot add it twice",
				footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
			});
		}
		itz_camp_get_cart_item();
	});

	$('body').on('submit', '#itz_register_form', function (e) {
		e.preventDefault();
		let password = $('#itz_parent_password_register').val();
		let confirmation_password = $('#itz_parent_confirmation_password_register').val();
		let player_password = $('#itz_player_password_register').val();
		let player_confirmation_password = $('#itz_player_confirmation_password_register').val();
		if (password != confirmation_password || player_password != player_confirmation_password) {
			$('.itz_register_error_message').text('The password confirmation does not match.');
			$('.itz_register_error_message').removeClass('itz-hidden');
			return false;
		}
		$.ajax({
			cache: false,
			type: "post",
			url: 'https://itz-academy.com/wp-json/itz-academy/v1/register',
			data: {
				parent_first_name: $('#itz_parent_first_name_register').val(),
				parent_last_name: $('#itz_parent_last_name_register').val(),
				parent_email: $('#itz_parent_email_register').val(),
				parent_phone_number: $('#itz_parent_phone_number_register').val(),
				parent_password: password,
				player_first_name: $('#itz_player_first_name_register').val(),
				player_last_name: $('#itz_player_last_name_register').val(),
				player_dob: $('#itz_player_dob_register').val(),
				player_password: player_password
			}, beforeSend: function () {
				$("#loading-overlay").show();
			}, success: function (response) {
				if (response.status == 'success') {
					localStorage.setItem('itz_user_id', response.user_id);
					Swal.fire({
						icon: "success",
						title: "Success!",
						text: 'Registration now active. You can continue booking lessons with your ITZ Academy account.',
					});
					$('#itz_lesson_search_form').submit();
				} else {
					$('.itz_register_error_message').text(response.message);
					$('.itz_register_error_message').removeClass('itz-hidden');
				}
				$("#loading-overlay").hide();
			}
		});
		return false;
	});

	$('body').on('click', '#itz_lost_password_btn', function (e) {
		e.preventDefault();
		let html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
			'<p>Please enter your username or email address. You will receive a password reset email via email.</p>' +
			'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_lost_password_error_message itz-hidden"></div>' +
			'<div style="margin-bottom: 15px;">' +
			'<label><strong>Username or E-mail *</strong></label>' +
			'<input type="text" name="itz_username_lost_password" id="itz_username_lost_password" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
			'</div>' +
			'<div class="itz-mb-3">' +
			'<button id="itz_submit_lost_password_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Reset password</button>' +
			'</div>' +
			'</div>';
		Swal.fire({
			title: "Lost Password",
			html: html,
			showCloseButton: true,
			showConfirmButton: false
		});
	});

	$('body').on('click', '#itz_submit_lost_password_btn', function (e) {
		e.preventDefault();
		let user_name = $('#itz_username_lost_password').val();
		if (user_name.length) {
			$.ajax({
				cache: false,
				type: "post",
				url: 'https://itz-academy.com/wp-json/itz-academy/v1/lost-password',
				data: {
					user_name: user_name
				}, beforeSend: function () {
					$("#loading-overlay").show();
				}, success: function (response) {
					if (response.status == 'success') {
						localStorage.setItem('itz_reset_password_key', response.reset_key);
						localStorage.setItem('itz_reset_password_user_id', response.user_id);
						let html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
							'<form action="" method="post" id="itz_reset_password_form" style="height: max-content;">' +
							'<p>Enter a new password below.</p>' +
							'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_reset_password_error_message itz-hidden"></div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>New Password *</strong></label>' +
							'<input type="password" name="itz_new_password" id="itz_new_password" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Re-enter New Password *</strong></label>' +
							'<input type="password" name="itz_confirmation_new_password" id="itz_confirmation_new_password" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Reset Password Key *</strong></label>' +
							'<input type="text" name="itz_reset_password_key" id="itz_reset_password_key" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<p class="itz-mb-3">Please check your email for the Reset Password Key</p>' +
							'<div class="itz-mb-3">' +
							'<button id="itz_submit_reset_password_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Save</button>' +
							'</div>' +
							'</form>' +
							'</div>';
						Swal.fire({
							title: "Lost Password",
							html: html,
							showCloseButton: true,
							showConfirmButton: false
						});
					} else {
						$('.itz_lost_password_error_message').text(response.message);
						$('.itz_lost_password_error_message').removeClass('itz-hidden');
					}
					$("#loading-overlay").hide();
				}
			});
		}
	});

	$('body').on('submit', '#itz_reset_password_form', function (e) {
		e.preventDefault();
		let password = $('#itz_new_password').val();
		let confirmation_password = $('#itz_confirmation_new_password').val();
		let reset_key = $('#itz_reset_password_key').val();
		let current_key = localStorage.getItem('itz_reset_password_key');
		let user_id = localStorage.getItem('itz_reset_password_user_id');
		if (password != confirmation_password) {
			$('.itz_reset_password_error_message').text('The password confirmation does not match.');
			$('.itz_reset_password_error_message').removeClass('itz-hidden');
			return false;
		}
		if (reset_key != current_key) {
			$('.itz_reset_password_error_message').text('The reset code provided is not valid.');
			$('.itz_reset_password_error_message').removeClass('itz-hidden');
			return false;
		}
		$.ajax({
			cache: false,
			type: "post",
			url: 'https://itz-academy.com/wp-json/itz-academy/v1/reset-password',
			data: {
				password: password,
				user_id: user_id
			}, beforeSend: function () {
				$("#loading-overlay").show();
			}, success: function (response) {
				if (response.status == 'success') {
					Swal.fire({
						icon: "success",
						title: "Success!",
						text: 'Password reset successfully.',
					});
				} else {
					$('.itz_reset_password_error_message').text(response.message);
					$('.itz_reset_password_error_message').removeClass('itz-hidden');
				}
				$("#loading-overlay").hide();
			}
		});
		return false;
	});

	$('body').on('submit', '.parent_waiver_form', function (e) {
		e.preventDefault();
		$.ajax({
			type: "post",
			url: "https://itz-academy.com/wp-json/itz-academy/v1/sign-waiver-form",
			data: {
				player_name: $('#waiver_form_player_name').val(),
				player_address: $('#waiver_form_player_address').val(),
				player_city: $('#waiver_form_player_city').val(),
				player_state: $('#waiver_form_player_state').val(),
				player_zipcode: $('#waiver_form_player_zipcode').val(),
				player_phone: $('#waiver_form_player_phone').val(),
				waiver_form_email: $('#waiver_form_email').val(),
				waiver_form_player_id: $('#waiver_form_player_id').val(),
				parent_name: $('#waiver_form_parent_name').val(),
				send_email: $('#waiver_form_send_email').is(':checked')
			}, beforeSend: function () {
				$("#loading-overlay").show();
			}, success: function (response) {
				if (response.status == "success") {
					$("#loading-overlay").hide();
					Swal.close();
					let current_camp_cart = JSON.parse(localStorage.getItem("itz_camp_cart"));
					let current_location_cart = JSON.parse(localStorage.getItem("itz_location_cart"));
					let current_lesson_cart = JSON.parse(localStorage.getItem("itz_lesson_cart"));
					let only_lesson = false;
					if (current_lesson_cart && !current_camp_cart && !current_location_cart) {
						only_lesson = true;
					}
					let itz_dest_order = JSON.parse(localStorage.getItem("itz_dest_order"));
					let order_id = "new_order";
					let coupon_code = "";
					if (itz_dest_order) {
						if (itz_dest_order.order_id) {
							order_id = itz_dest_order.order_id;
						}
						if (itz_dest_order.coupon_code) {
							coupon_code = itz_dest_order.coupon_code;
						}
					}
					let ordering_products = [];
					if (!Array.isArray(current_camp_cart)) {
						current_camp_cart = []
					}
					for (let i = 0; i < current_camp_cart.length; i++) {
						let single_product = {};
						single_product.id = current_camp_cart[i].id;
						single_product.quantity = current_camp_cart[i].quantity;
						let product_players = [];
						for (let j = 1; j <= parseInt(current_camp_cart[i].quantity); j++) {
							let name = $('#itz_checkout_' + current_camp_cart[i].id + '_' + j + '_player_name').val();
							let age = $('#itz_checkout_' + current_camp_cart[i].id + '_' + j + '_player_age').val();
							let grade = $('#itz_checkout_' + current_camp_cart[i].id + '_' + j + '_player_grade').val();
							name += " [Age " + age + "] [Grade " + grade + "]";
							product_players.push(name);
						}
						single_product.player = product_players;
						ordering_products.push(single_product);
					}
					$.ajax({
						type: "post",
						url: ajaxData.url,
						data: {
							action: "itz_checkout_process",
							payment_method: $('#itz_checkout_payment_method').val(),
							first_name: $('#itz_checkout_first_name').val(),
							last_name: $('#itz_checkout_last_name').val(),
							address: $('#itz_checkout_address').val(),
							city: $('#itz_checkout_city').val(),
							state: $('#itz_checkout_state').val(),
							zip_code: $('#itz_checkout_zip_code').val(),
							phone: $('#itz_checkout_phone').val(),
							email: $('#itz_checkout_email').val(),
							card_number: $('#itz_checkout_card_number').val(),
							card_expiration: $('#itz_checkout_card_expiration').val(),
							card_year: $('#card_year').val(),
							card_cvv: $('#itz_checkout_card_cvv').val(),
							ordering_products: ordering_products,
							renting_locations: current_location_cart,
							renting_lessons: current_lesson_cart,
							order_id: order_id,
							coupon_code: coupon_code,
							waiver_form_file: response.pdf_file
						}, beforeSend: function () {
							$('#itz_camp_checkout_form button').attr('disabled', 'disabled').html('<div class="itz-animate-spin itz-rounded-full itz-h-4 itz-w-4 itz-border-solid itz-border-b-2 itz-border-t-2 itz-border-r-0 itz-border-l-0 itz-border-white itz-inline-block itz-mr-1"></div>  Loading...');
							$('#itz_camp_cart_loading').show();
						}, success: function (response) {
							let message = "";
							if (response.message) {
								response.message.forEach(loopMessageArray);
							} else {
								message = "There is something wrong. Please contact Administrator"
							}
							function loopMessageArray(value, index, array) {
								message += "<p>" + value + "</p>";
							}
							if (response.status === "success") {
								Swal.fire({
									icon: 'success',
									title: "Successfully Ordered!",
									html: message,
									showCancelButton: true,
									showConfirmButton: true,
									confirmButtonText: 'Continue Shopping',
									cancelButtonText: "Close",
									closeOnConfirm: false,
									closeOnCancel: true,
								}).then((result) => {
									if (result.isConfirmed) {
										if (only_lesson === true) {
											window.location.href = 'https://prosocceracademy.net/';
										} else {
											window.location.href = 'https://prosocceracademy.net/';
										}
									}
								});
								$('#itz_camp_checkout_form').trigger('reset');
								localStorage.removeItem('itz_camp_cart');
								localStorage.removeItem('itz_location_cart');
								localStorage.removeItem('itz_lesson_cart');
								localStorage.removeItem('itz_dest_order');
								itz_camp_insert_cart_item();
							} else {
								Swal.fire({
									icon: 'error',
									title: "Oops!",
									html: message,
								});
							}
							$('#itz_camp_checkout_form button').removeAttr('disabled').html('Checkout');
							$('#itz_camp_cart_loading').hide();
						}
					});
				}
			}
		});
	});

	//
	$('body').on('click', '.parent_choose_lesson_suggest_time_btn', function (e) {
		e.preventDefault();
		$('#itz_lesson_search_date').val($(this).data('date'));
		$('#itz_lesson_search_duration_type').val('specific');
		$('#itz_lesson_search_time').val($(this).data('start-time'));
		Swal.close();
		$('#itz_lesson_search_form').submit();
		return false;
	});

	$('#itz_session_result_container').on('click', '.itz_session_booking_item', function (e) {
		e.preventDefault();
		let $this = $(this);
		let player_id = $this.data('player-id');
		if (player_id) {
			let sport = $this.data('sport');
			let session_type = parseInt($this.data('session-type'));

			// If the session is Growth Consultation, show booking options first
			if (sport == 'Growth Consultation' && session_type == 96) {
				let booking_options_html = "<button data-start='" + $this.data('start') +
					"' data-range='" + $this.data('session-range') +
					"' data-sport='" + $this.data('sport') +
					"' data-player='" + $this.data('player-id') +
					"' data-coach='" + $this.data('coach-id') +
					"' data-session-type='" + $this.data('session-type') +
					"' data-session-price='" + $this.data('session-price') +
					"' data-title='" + $this.data('title') +
					"' class='swal2-confirm swal2-book-growth-consultation-session-btn swal2-styled'>Book Single Session</button>";
				Swal.fire({
					title: "Booking Options",
					html: booking_options_html,
					showCloseButton: true,
					showConfirmButton: false
				});
				return false;
			}

			let package_booking_id = $this.data('package-booking-id');
			if (package_booking_id) {
				Swal.fire({
					icon: "success",
					title: "Success!",
					html: "You do not have to pay for this session. It will be taken out of your existing package(s).",
					showDenyButton: true,
					showCloseButton: true,
					confirmButtonText: `Attach Session`
				}).then((result) => {
					if (result.isConfirmed) {
						$("#loading-overlay").show();
						$.ajax({
							cache: false,
							type: "post",
							url: 'https://itz-academy.com/wp-json/itz-lesson/v1/attach-session',
							data: {
								action: "itz_attach_session_for_player",
								package_booking_id: $this.data("package-booking-id"),
								lesson_type_id: $this.data("session-type"),
								start_time: $this.data("start"),
								time_range: $this.data("session-range"),
								player_id: $this.data("player-id"),
								coach_id: $this.data("coach-id"),
							},
							success: function (response) {
								$("#loading-overlay").hide();
								if (response.status === "success") {
									Swal.fire({
										icon: "success",
										title: "Success!",
										text: response.message,
									});
								} else {
									if (response.status === "error") {
										Swal.fire({
											icon: "error",
											title: "Oops!",
											html: response.message
										});
									} else {
										Swal.fire({
											icon: "error",
											title: "Oops!",
											html: "There is something wrong. Please contact Administrator",
										});
									}
								}
							}
						});
					}
				});
				return false;
			}
			// Check has package in cart
			let player = $this.data('player-id');
			let available_package_ids = $this.data('package-ids').toString();
			let available_package_ids_arr = available_package_ids.split(',').map(x => +x);
			let has_package_in_cart = false;
			let current_lesson_cart = JSON.parse(
				localStorage.getItem("itz_lesson_cart")
			);

			let package_arr = [];
			if (Array.isArray(current_lesson_cart) && current_lesson_cart) {
				for (let i = 0; i < current_lesson_cart.length; i++) {
					if (current_lesson_cart[i].type == 'package_lesson') {
						package_arr.push(current_lesson_cart[i]);
					}
				}
			}
			if (package_arr.length > 0) {
				for (let j = 0; j < package_arr.length; j++) {
					if (package_arr[j].attached_lesson < package_arr[j].max_lesson 
						&& available_package_ids_arr.includes(parseInt(package_arr[j].package_id)) 
						&& (package_arr[j].player == player || package_arr[j].player == '')
						) {
						has_package_in_cart = true;
						if (package_arr[j].player == '') {
							for (let i = 0; i < current_lesson_cart.length; i++) {
								if (current_lesson_cart[i].type == 'package_lesson' && current_lesson_cart[i].id == package_arr[j].id) {
									current_lesson_cart[i].player = player;
								}
							}
							localStorage.setItem('itz_lesson_cart', JSON.stringify(current_lesson_cart));
						}
						break;
					}
				}
			}
			if (has_package_in_cart) {
				let status = itz_lesson_update_cart('add_lesson', $this);
				if (status === "success") {
					Swal.fire({
						icon: "success",
						title: "Success!",
						text: "Session successfully added!",
						footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
					});
				} else {
					Swal.fire({
						icon: "error",
						title: "Oops!",
						html: "This Session is already existed in the cart. You cannot add it twice",
						footer: '<a href="' + ajaxData.cart_url + '">View Cart</a>'
					});
				}
				itz_camp_get_cart_item();
			} else {
				$.ajax({
					cache: false,
					type: "get",
					url: 'https://itz-academy.com/wp-json/itz-lesson/v1/lesson-packages',
					data: {
						package_ids: $this.data('package-ids'),
						player_id: $this.data('player-id')
					}, beforeSend: function () {
						$("#loading-overlay").show();
					}, success: function (response) {
						if (response) {
							let buying_options_html = "<button data-start='" +
								$this.data('start') +
								"' data-range='" + $this.data('session-range') +
								"' data-sport='" + $this.data('sport') +
								"' data-location-type='" + $this.data('location-type') +
								"' data-location-id='" + $this.data('location-id') +
								"' data-lane='" + $this.data('lane') +
								"' data-player='" + $this.data('player-id') +
								"' data-coach='" + $this.data('coach-id') +
								"' data-session-type='" + $this.data('session-type') +
								"' data-session-price='" + $this.data('session-price') +
								"' data-package-booking-id='" + $this.data('package-booking-id') +
								"' data-package-ids='" + $this.data('package-ids') +
								"' data-title='" + $this.data('title') +
								"' class='swal2-confirm swal2-buy-single-lesson-btn swal2-styled'>Buy Single Session</button>";
							// console.log(response);
							for (let i = 0; i < response.length; i++) {
								buying_options_html += "<button data-start='" +
									$this.data('start') +
									"' data-range='" + $this.data('session-range') +
									"' data-sport='" + $this.data('sport') +
									"' data-player='" + $this.data('player-id') +
									"' data-coach='" + $this.data('coach-id') +
									"' data-session-type='" + $this.data('session-type') +
									"' data-session-price='" + $this.data('session-price') +
									"' data-package-booking-id='" + $this.data('package-booking-id') +
									"' data-title='" + $this.data('title') +
									"' data-package-ids='" + $this.data('package-ids') +
									"' data-package-id='" + response[i].id +
									"' data-package-name='" + response[i].name +
									"' data-package-price='" + response[i].price +
									"' data-package-category-ids='" + response[i].categories +
									"' data-package-max-lesson='" + response[i].max_lesson +
									"' class='swal2-deny swal2-buy-lesson-package-btn swal2-styled'>Buy " + response[i].name + "</button>";
							}
							Swal.fire({
								title: "Buying Options",
								html: buying_options_html,
								showCloseButton: true,
								showConfirmButton: false
							});
						}
						$("#loading-overlay").hide();
					}
				});
			}
		} else {
			if (child_ids) {
				let child_id_arr = child_ids.split(',').map(x => +x);
				let child_name_arr = child_names.split(',');
				let choose_player_html = "";
				for (let i = 0; i < child_id_arr.length; i++) {
					choose_player_html += "<button data-player-id='" +
						child_id_arr[i] +
						"' class='swal2-deny swal2-choose-player-btn swal2-styled'>" + child_name_arr[i] + "</button>";
				}
				Swal.fire({
					title: "Choose Player",
					html: choose_player_html,
					showCloseButton: true,
					showConfirmButton: false
				});
			} else {
				Swal.fire({
					title: "Login Required",
					html: "Please Login or Register to continue",
					showDenyButton: true,
					showConfirmButton: true,
					showCloseButton: true,
					allowOutsideClick: false,
					allowEscapeKey: false,
					confirmButtonText: "Login",
					denyButtonText: "Register"
				}).then((result) => {
					if (result.isConfirmed) {
						let login_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
							'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_login_error_message itz-hidden"></div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Username or E-mail *</strong></label>' +
							'<input type="text" name="itz_username_login" id="itz_username_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Password *</strong></label>' +
							'<input type="password" name="itz_password_login" id="itz_password_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
							'</div>' +
							'<div class="itz-text-center itz-mb-3">' +
							'<button id="itz_submit_login_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Login</button>' +
							'</div>' +
							'<p class="itz-text-center"><a href="#" id="itz_lost_password_btn">Lost your password?</a></p>' +
							'</div>';
						Swal.fire({
							title: "Login",
							html: login_form_html,
							showCloseButton: true,
							showConfirmButton: false,
							clickClose: false
						});
					} else if (result.isDenied) {
						let register_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
							'<form action="" method="post" id="itz_register_form" style="height: max-content;">' +
							'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_register_error_message itz-hidden"></div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent First Name *</strong></label>' +
							'<input type="text" name="itz_parent_first_name_register" id="itz_parent_first_name_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent Last Name *</strong></label>' +
							'<input type="text" name="itz_parent_last_name_register" id="itz_parent_last_name_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent Email *</strong></label>' +
							'<input type="email" name="itz_parent_email_register" id="itz_parent_email_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent Phone Number *</strong></label>' +
							'<input type="text" name="itz_parent_phone_number_register" id="itz_parent_phone_number_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent Password *</strong></label>' +
							'<input type="password" name="itz_parent_password_register" id="itz_parent_password_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Parent Confirmation Password *</strong></label>' +
							'<input type="password" name="itz_parent_confirmation_password_register" id="itz_parent_confirmation_password_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Player First Name *</strong></label>' +
							'<input type="text" name="itz_player_first_name_register" id="itz_player_first_name_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Player Last Name *</strong></label>' +
							'<input type="text" name="itz_player_last_name_register" id="itz_player_last_name_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Player Date of Birth *</strong></label>' +
							'<input type="date" name="itz_player_dob_register" id="itz_player_dob_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Player Password *</strong></label>' +
							'<input type="password" name="itz_player_password_register" id="itz_player_password_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div style="margin-bottom: 15px;">' +
							'<label><strong>Player Confirmation Password *</strong></label>' +
							'<input type="password" name="itz_player_confirmation_password_register" id="itz_player_confirmation_password_register" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;" required/>' +
							'</div>' +
							'<div class="itz-text-center">' +
							'<button type="submit" id="itz_submit_register_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Register</button>' +
							'</div></div>' +
							'</div>';
						Swal.fire({
							title: "Register",
							html: register_form_html,
							showCloseButton: true,
							showConfirmButton: false,
							allowOutsideClick: false,
							allowEscapeKey: false
						});
					} else {
						return false;
					}
				});
			}
		}
		//
		itz_camp_get_cart_item();
		return false;
	});

	/* Lesson Booking V2 */
	if ($('#itz_lesson_booking_wrapper').length) {
		$('body').on('click', '.itz-lesson-booking-choose-coach-btn', function (e) {
			e.preventDefault();
			$('.itz-lesson-booking-coach-item').addClass('itz-hidden');
			$(this).parents('.itz-lesson-booking-coach-item').removeClass('itz-hidden');
			$(this).parents('.itz-lesson-booking-coach-info').addClass('itz-hidden');
			$(this).parents('.itz-lesson-booking-coach-item').find('.itz-lesson-booking-coach-lesson-list').removeClass('itz-hidden');
			$("html, body").animate({ scrollTop: 0 }, "slow");
		});

		$('body').on('click', '.itz-lesson-booking-coach-lesson-item', function (e) {
			e.preventDefault();
			let coach_id = $(this).data('coach-id');
			let sport = $(this).data('sport');
			let lesson_type = $(this).data('lesson-type');
			let lesson_type_name = $(this).data('lesson-type-name');
			$('.itz-lesson-booking-coach-list').addClass('itz-hidden');
			$('#itz_lesson_search_form #itz_lesson_search_sport').val(sport);
			$('#itz_lesson_search_form #itz_lesson_search_type').val(lesson_type);
			$('#itz_lesson_search_form #itz_lesson_search_coach').val(coach_id);
			$('#itz_lesson_search_form .itz-lesson-search-form-heading').text(lesson_type_name);
			$('#itz_lesson_search_form').removeClass('itz-hidden');
			$("html, body").animate({ scrollTop: 0 }, "slow");
		});
	}
	/* End */

	$('#itz_lesson_result_contact_button').on('click', function (e) {
		e.preventDefault();
		let itz_submission_id = $(this).data('itz-submission-id');
		let itz_parent_id = $(this).data('itz-parent-id');
		$.ajax({
			cache: false,
			type: "post",
			url: 'https://itz-academy.com/wp-json/itz-lesson/v1/send-lesson-form-contact-request',
			data: {
				itz_submission_id: itz_submission_id,
				itz_parent_id: itz_parent_id
			}, beforeSend: function () {
				$('#loading-overlay').show();
			}, success: function (response) {
				// console.log(response);
				if (response.status == 'success') {
					Swal.fire({
						icon: 'success',
						title: "Success!",
						html: response.message
					});
				} else {
					Swal.fire({
						icon: 'error',
						title: "Oops!",
						html: response.message
					});
				}
				$('#loading-overlay').hide();
			}
		});
	});

	$('#itz_sign_up_monthly_membership_btn').on('click', function(e) {
		e.preventDefault();
		if ($('#itz_is_player_logged_in').val() !== 'Yes') {
			let login_form_html = '<div style="width: 80%; margin: auto; padding: 30px; text-align: left;">' +
				'<div class="itz-p-3 itz-bg-red-300 itz-text-red-600 itz-mb-5 itz_login_error_message itz-hidden"></div>' +
				'<div style="margin-bottom: 15px;">' +
				'<label><strong>Username or E-mail *</strong></label>' +
				'<input type="text" name="itz_username_login" id="itz_username_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
				'</div>' +
				'<div style="margin-bottom: 15px;">' +
				'<label><strong>Password *</strong></label>' +
				'<input type="password" name="itz_password_login" id="itz_password_login" style="display: block; width: 100%; padding: 0.5rem; margin-top: 5px;"/>' +
				'</div>' +
				'<div class="itz-text-center itz-mb-3">' +
				'<button id="itz_session_submit_login_btn" style="padding: 12px 35px; cursor: pointer; font-weight: bold; border-radius: unset; border: none;">Login</button>' +
				'</div>' +
				'<p class="itz-text-center"><a href="#" id="itz_lost_password_btn">Lost your password?</a></p>' +
				'</div>';
			Swal.fire({
				title: "Login",
				html: login_form_html,
				showCloseButton: true,
				showConfirmButton: false,
				clickClose: false
			});
		} else {
			let has_monthly_membership_cart = localStorage.getItem("itz_monthly_membership_cart");
			if (has_monthly_membership_cart == 'Yes') {
				Swal.fire({
					icon: "info",
					title: "Info!",
					text: "You have already added Group Training Monthly Membership to cart. Please go to cart page to checkout.",
					footer: '<a href="<?php echo get_permalink(463); ?>">View Cart</a>'
				});
			} else {
				$.ajax({
					cache: false,
					type: "post",
					url: "https://itz-academy.com/wp-json/external-camp/v1/gf-group-training-add-monthly-membership-to-cart",
					data: {
						player_id: $('#itz_player_id').val()
					}, beforeSend: function () {
						$("#loading-overlay").show();
					}, success: function (response) {
						if (response) {
							if (response.status == 'success') {
								localStorage.setItem("itz_monthly_membership_cart", "Yes");
								localStorage.setItem("itz_monthly_membership_price", response.monthly_membership_price);
								Swal.fire({
									icon: "success",
									title: "Success!",
									text: "Group Training Monthly Membership successfully added!",
									footer: '<a href="<?php echo get_permalink(463); ?>">View Cart</a>'
								});
							} else if (response.status == 'info') {
								Swal.fire({
									icon: "info",
									title: "Info!",
									text: response.message,
									footer: '<a href="<?php echo get_permalink(463); ?>">View Cart</a>'
								});
							} else {
								Swal.fire({
									icon: "error",
									title: "Oops!",
									html: response.message,
									footer: '<a href="<?php echo get_permalink(463); ?>">View Cart</a>'
								});
							}
							itz_camp_get_cart_item();
						}
						$("#loading-overlay").hide();
					}
				});
			}
		}
	});

})(jQuery);