(function () {
	'use strict';

	/* 头部滚动状态 */
	var header = document.getElementById( 'site-header' );

	function onScroll() {
		if ( ! header ) return;
		header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	/* 移动端菜单 */
	var toggle = document.querySelector( '.menu-toggle' );
	var nav = document.getElementById( 'site-nav' );

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-label', open ? '收起菜单' : '展开菜单' );
		} );

		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.setAttribute( 'aria-label', '展开菜单' );
			}
		} );
	}

	/* Logo 放大预览 */
	var logoModal = document.getElementById( 'logo-modal' );
	var logoLastFocused = null;

	function openLogo() {
		if ( ! logoModal ) return;
		logoLastFocused = document.activeElement;
		logoModal.hidden = false;
		document.body.style.overflow = 'hidden';
		var closeBtn = logoModal.querySelector( '.logo-modal-close' );
		if ( closeBtn ) closeBtn.focus();
	}

	function closeLogo() {
		if ( ! logoModal || logoModal.hidden ) return;
		logoModal.hidden = true;
		document.body.style.overflow = '';
		if ( logoLastFocused && logoLastFocused.focus ) logoLastFocused.focus();
	}

	document.addEventListener( 'click', function ( event ) {
		var brand = event.target.closest( '.brand[data-logo-zoom]' );
		if ( brand ) {
			event.preventDefault();
			openLogo();
			return;
		}

		if ( logoModal && ! logoModal.hidden && event.target.hasAttribute( 'data-logo-close' ) ) {
			closeLogo();
		}
	} );

	/* 视频弹窗 */
	var modal = document.getElementById( 'video-modal' );
	var modalInner = modal ? modal.querySelector( '.video-modal-inner' ) : null;
	var lastFocused = null;

	function isVideoFile( url ) {
		return /\.(mp4|webm|ogg)(\?|$)/i.test( url );
	}

	function openVideo( url, type ) {
		if ( ! url ) return;

		if ( 'link' === type ) {
			window.open( url, '_blank', 'noopener,noreferrer' );
			return;
		}

		if ( ! modal || ! modalInner ) return;

		lastFocused = document.activeElement;
		modalInner.innerHTML = '';

		var media;
		if ( isVideoFile( url ) ) {
			media = document.createElement( 'video' );
			media.controls = true;
			media.autoplay = true;
			media.src = url;
		} else {
			media = document.createElement( 'iframe' );
			media.src = url;
			media.title = '视频播放';
			media.allow = 'autoplay; encrypted-media; picture-in-picture';
			media.allowFullscreen = true;
		}

		modalInner.appendChild( media );
		modal.hidden = false;
		document.body.style.overflow = 'hidden';

		var closeBtn = modal.querySelector( '.video-modal-close' );
		if ( closeBtn ) closeBtn.focus();
	}

	function closeVideo() {
		if ( ! modal || modal.hidden ) return;

		modal.hidden = true;
		modalInner.innerHTML = '';
		document.body.style.overflow = '';

		if ( lastFocused && lastFocused.focus ) lastFocused.focus();
	}

	document.addEventListener( 'click', function ( event ) {
		var thumb = event.target.closest( '.video-thumb' );

		if ( thumb ) {
			var card = thumb.closest( '[data-video-url]' );
			var url = card ? card.getAttribute( 'data-video-url' ) : '';
			if ( url ) {
				event.preventDefault();
				openVideo( url, card.getAttribute( 'data-video-type' ) );
			}
			return;
		}

		if ( modal && ( event.target === modal || event.target.classList.contains( 'video-modal-close' ) ) ) {
			closeVideo();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			closeLogo();
			closeVideo();
			return;
		}

		if ( ( event.key === 'Enter' || event.key === ' ' ) && event.target.classList && event.target.classList.contains( 'video-thumb' ) ) {
			event.preventDefault();
			var card = event.target.closest( '[data-video-url]' );
			var url = card ? card.getAttribute( 'data-video-url' ) : '';
			if ( url ) openVideo( url, card.getAttribute( 'data-video-type' ) );
		}
	} );
})();
