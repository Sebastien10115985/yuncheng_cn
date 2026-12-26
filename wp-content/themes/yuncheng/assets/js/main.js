(function () {
	'use strict';

	var I18N = window.YC_I18N || { menuOpen: '展开菜单', menuClose: '收起菜单', videoTitle: '视频播放' };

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
			toggle.setAttribute( 'aria-label', open ? I18N.menuClose : I18N.menuOpen );
		} );

		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.setAttribute( 'aria-label', I18N.menuOpen );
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
			media.title = I18N.videoTitle;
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

/* 网络技术板块：前台程序化生成 Linux 网络 / TCP-IP 协议栈 / 报文加密动态背景 */
(function () {
	'use strict';

	var section = document.getElementById( 'network-technology' );
	if ( ! section ) return;
	var canvas = section.querySelector( '.network-bg-canvas' );
	if ( ! canvas || ! canvas.getContext ) return;
	var ctx = canvas.getContext( '2d' );
	if ( ! ctx ) return;

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var HEX = '0123456789ABCDEF';
	var TAGS = [ 'ETH', 'IPv4', 'TCP', 'TLS 1.3', 'AES-256-GCM', 'UDP', 'ICMP', 'DNS', 'SSH' ];
	var w = 0, h = 0, t = 0, last = 0, raf = 0, visible = true;
	var streams = [], nodes = [], links = [];

	function rand( seed ) {
		var x = Math.sin( seed * 127.1 + 311.7 ) * 43758.5453;
		return x - Math.floor( x );
	}

	function build() {
		var rect = section.getBoundingClientRect();
		w = Math.max( 1, Math.round( rect.width ) );
		h = Math.max( 1, Math.round( rect.height ) );
		var dpr = Math.min( window.devicePixelRatio || 1, 2 );
		canvas.width = Math.round( w * dpr );
		canvas.height = Math.round( h * dpr );
		ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );

		streams = [];
		var rows = Math.max( 6, Math.ceil( h / 64 ) );
		var cols = Math.max( 16, Math.ceil( w / 22 ) );
		for ( var i = 0; i < rows; i++ ) {
			var bytes = [];
			for ( var j = 0; j < cols; j++ ) {
				bytes.push(
					HEX[ Math.floor( rand( i * 97 + j * 13 ) * 16 ) ] +
					HEX[ Math.floor( rand( i * 53 + j * 29 + 7 ) * 16 ) ]
				);
			}
			streams.push( {
				y: i * 64 + 30,
				speed: 12 + rand( i + 3 ) * 22,
				offset: rand( i + 11 ) * 1000,
				bytes: bytes,
				hi: Math.floor( rand( i + 21 ) * cols )
			} );
		}

		nodes = [];
		var count = 14;
		for ( var k = 0; k < count; k++ ) {
			nodes.push( {
				x: ( 0.06 + 0.88 * rand( k * 3 + 1 ) ) * w,
				y: ( 0.08 + 0.84 * rand( k * 3 + 2 ) ) * h,
				r: 2 + rand( k * 3 + 3 ) * 2.2,
				phase: rand( k + 40 ) * Math.PI * 2
			} );
		}
		links = [];
		for ( var a = 0; a < nodes.length; a++ ) {
			for ( var b = a + 1; b < nodes.length; b++ ) {
				var dx = nodes[ a ].x - nodes[ b ].x;
				var dy = nodes[ a ].y - nodes[ b ].y;
				if ( Math.sqrt( dx * dx + dy * dy ) < Math.min( w, h ) * 0.42 ) {
					links.push( { a: a, b: b, phase: rand( a * 17 + b ) } );
				}
			}
		}
	}

	function draw() {
		ctx.clearRect( 0, 0, w, h );

		// 1) 终端网格
		ctx.strokeStyle = 'rgba(14, 143, 127, 0.08)';
		ctx.lineWidth = 1;
		ctx.beginPath();
		for ( var gx = 0; gx <= w; gx += 48 ) { ctx.moveTo( gx + 0.5, 0 ); ctx.lineTo( gx + 0.5, h ); }
		for ( var gy = 0; gy <= h; gy += 48 ) { ctx.moveTo( 0, gy + 0.5 ); ctx.lineTo( w, gy + 0.5 ); }
		ctx.stroke();

		// 2) 十六进制报文流
		ctx.font = '11px ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';
		ctx.textBaseline = 'middle';
		var cell = 22;
		for ( var i = 0; i < streams.length; i++ ) {
			var s = streams[ i ];
			var shift = reduceMotion ? 0 : ( t * s.speed + s.offset ) % ( s.bytes.length * cell );
			var first = Math.floor( shift / cell );
			var frac = shift % cell;
			for ( var c = -1; c < s.bytes.length + 1; c++ ) {
				var x = c * cell - frac;
				if ( x < -cell || x > w + cell ) continue;
				var idx = ( ( c + first ) % s.bytes.length + s.bytes.length ) % s.bytes.length;
				var hi = idx === s.hi || idx % 17 === 0;
				ctx.fillStyle = hi ? 'rgba(14, 143, 127, 0.34)' : 'rgba(60, 108, 122, 0.13)';
				ctx.fillText( s.bytes[ idx ], x, s.y );
			}
		}

		// 3) 网络拓扑连线与流动数据包
		for ( var l = 0; l < links.length; l++ ) {
			var n1 = nodes[ links[ l ].a ];
			var n2 = nodes[ links[ l ].b ];
			ctx.strokeStyle = 'rgba(14, 143, 127, 0.18)';
			ctx.lineWidth = 1;
			ctx.beginPath();
			ctx.moveTo( n1.x, n1.y );
			ctx.lineTo( n2.x, n2.y );
			ctx.stroke();
			if ( ! reduceMotion ) {
				var p = ( t * 0.18 + links[ l ].phase ) % 1;
				ctx.fillStyle = 'rgba(14, 143, 127, 0.8)';
				ctx.beginPath();
				ctx.arc( n1.x + ( n2.x - n1.x ) * p, n1.y + ( n2.y - n1.y ) * p, 1.8, 0, Math.PI * 2 );
				ctx.fill();
			}
		}
		for ( var k = 0; k < nodes.length; k++ ) {
			var nd = nodes[ k ];
			var pulse = reduceMotion ? 0.5 : ( 0.5 + 0.5 * Math.sin( t * 1.4 + nd.phase ) );
			ctx.fillStyle = 'rgba(14, 143, 127, ' + ( 0.3 + 0.4 * pulse ).toFixed( 3 ) + ')';
			ctx.beginPath();
			ctx.arc( nd.x, nd.y, nd.r, 0, Math.PI * 2 );
			ctx.fill();
		}

		// 4) 协议栈 / 加密标签水印
		ctx.font = '10px ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';
		ctx.fillStyle = 'rgba(14, 143, 127, 0.22)';
		for ( var m = 0; m < TAGS.length; m++ ) {
			var ty = 40 + m * 30;
			if ( ty < h - 20 ) ctx.fillText( '[' + TAGS[ m ] + ']', w - 130, ty );
		}
	}

	function loop( now ) {
		if ( ! visible ) { raf = 0; return; }
		var dt = last ? Math.min( ( now - last ) / 1000, 0.1 ) : 0;
		last = now;
		t += dt;
		draw();
		raf = window.requestAnimationFrame( loop );
	}

	function start() {
		if ( raf || ! visible ) return;
		if ( reduceMotion ) { draw(); return; }
		last = 0;
		raf = window.requestAnimationFrame( loop );
	}

	function stop() {
		if ( raf ) { window.cancelAnimationFrame( raf ); raf = 0; }
	}

	build();
	draw();

	var resizeTimer = 0;
	window.addEventListener( 'resize', function () {
		window.clearTimeout( resizeTimer );
		resizeTimer = window.setTimeout( function () { build(); draw(); }, 150 );
	} );

	if ( 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			visible = entries[ 0 ].isIntersecting;
			if ( visible ) start(); else stop();
		}, { threshold: 0.01 } ).observe( section );
	} else {
		start();
	}
})();
