
// Ali sheraz 8435026

// updated script file with when logged out use local stroage and Ajax for logged in

var storKEY = 'a4_8435026_wishlist';   // localStorage key for prod id
var wishlist = [];             // current list 


function localWish() {
  try { 
	return JSON.parse(localStorage.getItem(storKEY)) || []; 
  }	
  catch (e) { 
  return []; 
  }
}

// send POST to wishlistAPI and send back JSON
function api(action, data, callback) {
  var body = new URLSearchParams(data);
  body.append('action', action);
  fetch('wishlist_ajax.php', { method: 'POST', body: body })
    .then(function (r) { return r.json(); })
    .then(callback);
}

function esc(m) {
	var temp = document.createElement('div');
	temp.textContent = m;
	return temp.innerHTML.replace(/"/g, '&quot;');
}



// if signed in merge brwoser list data into server and clear local
// simimlar but shortend

function initWishlist() {
    var loc = localWish();
	if(!LOGGED_IN) {
		wishlist = loc; reload(); return;
	}
	
    api(loc.length ? 'merge' : 'get', { ids: JSON.stringify(loc) }, function (res) {
    if (res.ok) {
		wishlist = res.list;
    }
    if (res.ok && loc.length) {
		localStorage.removeItem(storKEY); // clear after the server got the data
    }
    reload();
  });
}


// add or remove products from wishpage when clikc
function toggleWishlist(id) {
  var pos = wishlist.indexOf(id);   // if return -1 means not in lsit 

  if (LOGGED_IN) {
    api(pos > -1 ? 'remove' : 'add', { id: id }, function (res) {
		if (res.ok) wishlist = res.list;
	reload();
    });
  } 
  else {
    if (pos > -1) wishlist.splice(pos, 1); else wishlist.push(id);
    localStorage.setItem(storKEY, JSON.stringify(wishlist));
    reload();
  }
}


// helper update add remove button and  reload wish page
function reload() {
  var buttons = document.querySelectorAll('.wishlist-btn');
  for (var i = 0; i < buttons.length; i++) {
    var inList = wishlist.indexOf(buttons[i].dataset.id) > -1;
    buttons[i].innerText = inList ? 'Remove from WishList' : 'Add to WishList';
    buttons[i].classList.toggle('in-list', inList);
  }
  renderWishlistPage();
}

// gets product data from server and list it for wishpage
function renderWishlistPage() {
  var box = document.getElementById('wishlist-container');
  if (!box) {
    return;   // not on the wishlist page
  }
  if (wishlist.length === 0) {
    box.innerHTML = '<div class="empty-message">Wishlist empty.</div>';
    return;
  }
  
  api('products', {ids : JSON.stringify(wishlist) }, function (res) {
	 
	 if (!LOGGED_IN) {                            // remove product if admin deltes it
		wishlist = res.products.map(function (p) { return String(p.id); });
		localStorage.setItem(storKEY, JSON.stringify(wishlist));
    }
	
    box.innerHTML = res.products.map(function (p) {
      return '<div class="wishlist-summary-item"><img src="' + esc(p.image) + '" alt="" style="width:70px;height:70px;object-fit:cover;">' +
        '<a class="wishlist-item-title" href="product.php?id=' + p.id + '">' + esc(p.name) + ' - $' + Number(p.price).toFixed(2) + '</a>' +
        '<button class="remove-text-btn remove-btn" data-id="' + p.id + '">Remove Item</button></div>';
    }).join('') || '<div class="empty-message">Wishlist empty.</div>';
  });
}

// new listener
	document.addEventListener('click', function (e) {
		var b = e.target.closest('.wishlist-btn, .remove-btn');
	if(b) {
		toggleWishlist(b.dataset.id);
	}
	});
	
// search
var searchBox = document.getElementById('search-input');
var searchTimer;
if (searchBox) {
  searchBox.addEventListener('input', function () {
    clearTimeout(searchTimer);                       // wait until typing pauses
    searchTimer = setTimeout(function () {
      fetch('search_ajax.php?q=' + encodeURIComponent(searchBox.value) + '&t=' + encodeURIComponent(searchBox.dataset.tags))
        .then(function (r) { return r.text(); })
        .then(function (cards) {
          document.getElementById('product-grid').innerHTML = cards;
          reload();
        });
    }, 250);
  });
}
	
// night mode
// https://youtu.be/_gKEUYarehE
var themeBtn = document.getElementById('theme-toggle');

if(themeBtn) {
	var tempr = document.documentElement;
	var label = function () { themeBtn.textContent = tempr.getAttribute('data-theme') == 'dark' ? 'Light mode' 
	: 'Night mode';
	};
	label();
	themeBtn.addEventListener('click', function() {
	var t = tempr.getAttribute('data-theme') == 'dark' ? 'light' : 'dark';
    tempr.setAttribute('data-theme', t);
    localStorage.setItem('a4_theme', t);
    label();
  });
} 
		
	
	document.addEventListener('DOMContentLoaded', initWishlist);


// --------------------------------------
// old stuff
	
/*	
//local storage to store data after reload
	function getWishlist() {
	let memory = localStorage.getItem('niagara_wishlist');
	return memory ? JSON.parse(memory) : [];
	}
	
	
	function saveWishList(list) {
	localStorage.setItem('niagara_wishlist', JSON.stringify(list));
	updateButtonVisualStates();
	}
	// look at each target at index for keeping or removing 
	// @param proId, short for productID
	function toggleWishlist(proId) {
	
	let currL = getWishlist();
	let index = currL.findIndex(item => item.proId === proId);
	
	if(index > -1) {
	currL.splice(index, 1); // found element, remove if alreayd there
	} 
	else {
    // Find the product item container card layout element block in HTML
    let container = document.querySelector(`[data-id="${proId}"]`);
    let name = "Unknown Product";
    
    if (container) {
      // Safely reads the text inside your product title class wrapper
      let titleElement = container.querySelector('.product-title');
      if (titleElement) {
        name = titleElement.innerText.trim();
      }
    }
    
    currL.push({ proId: proId, name: name }); // Push item data row object into memory
  }
  saveWishList(currL);
}

	function updateButtonVisualStates() {
	let currL = getWishlist();
	
	document.querySelectorAll('.product-item').forEach(container => {
	let proId = container.getAttribute('data-id');
	let button = container.querySelector('.wishlist-btn');
	if (!button || !proId) return;
	
	let isInWishL = currL.some(item => item.proId === proId);
    setButtonVisualState(button, isInWishL); 
  });
	
	// update indv product single element present on current pageX
	
	let singleContainer  = document.querySelector('.individual-product-container');
	
	if(singleContainer) {
		let proId = singleContainer.getAttribute('data-id');
		let button = singleContainer.querySelector('.wishlist-btn');
		
		if(button && proId) {
				let isInWishL = currL.some(item => item.proId === proId);
				setButtonVisualState(button, isInWishL);
		}
	}
}
// helper method to match styleing properties 
		function setButtonVisualState(button, isInWishL) {
			if(isInWishL) {
				button.innerText = "Remove from WishList";
				button.style.background = "#B22222"; //firebrick red theme
				button.style.color = "white";
	}
	else {
		button.innerText = "Add to WishList";
		button.style.backgroundColor = "white";
		button.style.color = "#008CBA"; // blue
	}
}
window.addEventListener('DOMContentLoaded', updateButtonVisualStates);
window.addEventListener('storage', function(e) {
  if (e.key === 'niagara_wishlist') {
    updateButtonVisualStates();
  }
});
	
	*/
	