/**
 * Main Theme JavaScript (assets/js/main.js)
 * Consolidated, Deduplicated & Security-Hardened Frontend Controller.
 *
 * @package Devnahian_School_Website
 */
document.addEventListener( 'DOMContentLoaded', () => {
	'use strict';

	// =========================================================================
	// 1. Mobile Navigation Menu & Dropdown Toggle
	// =========================================================================
	const mobileToggle = document.querySelector( '.dnt-mobile-toggle' );
	const navMenu = document.querySelector( '.dnt-nav-menu' );

	if ( mobileToggle && navMenu ) {
		const hamburgerSVG = '<svg class="dnt-icon-md" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>';
		const closeSVG = '<svg class="dnt-icon-md" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';

		const setMenuState = ( open ) => {
			navMenu.classList.toggle( 'is-active', open );
			mobileToggle.classList.toggle( 'is-active', open );
			mobileToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			mobileToggle.innerHTML = open ? closeSVG : hamburgerSVG;
		};

		mobileToggle.addEventListener( 'click', ( e ) => {
			e.stopPropagation();
			const isOpen = navMenu.classList.contains( 'is-active' );
			setMenuState( ! isOpen );
		} );

		// Mobile dropdown toggle on touch/small screens (matches 992px CSS breakpoint)
		navMenu.querySelectorAll( '.dnt-has-dropdown > .dnt-nav-link, .menu-item-has-children > .dnt-nav-link' ).forEach( ( link ) => {
			link.addEventListener( 'click', ( e ) => {
				if ( window.innerWidth <= 992 ) {
					const parentLi = link.parentElement;
					const submenu = parentLi ? parentLi.querySelector( '.dnt-dropdown-menu' ) : null;
					if ( submenu ) {
						e.preventDefault();
						const willOpen = ! parentLi.classList.contains( 'is-open' );
						parentLi.classList.toggle( 'is-open', willOpen );
						link.setAttribute( 'aria-expanded', willOpen ? 'true' : 'false' );
					}
				}
			} );
		} );

		// Close menu when clicking outside
		document.addEventListener( 'click', ( event ) => {
			if ( navMenu.classList.contains( 'is-active' ) && ! mobileToggle.contains( event.target ) && ! navMenu.contains( event.target ) ) {
				setMenuState( false );
			}
		} );

		// Close menu on Escape key
		document.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && navMenu.classList.contains( 'is-active' ) ) {
				setMenuState( false );
				mobileToggle.focus();
			}
		} );

		// Reset mobile menu state when resizing back to desktop
		window.addEventListener( 'resize', () => {
			if ( window.innerWidth > 992 && navMenu.classList.contains( 'is-active' ) ) {
				setMenuState( false );
			}
		} );
	}

	// =========================================================================
	// 2. Apply Data Background Images Safely (XSS & Protocol Protected)
	// =========================================================================
	document.querySelectorAll( '[data-bg]' ).forEach( ( el ) => {
		const rawBg = ( el.getAttribute( 'data-bg' ) || '' ).trim();
		if ( rawBg && /^(https?:\/\/|\/|\.\/|\.\.\/)/i.test( rawBg ) ) {
			const safeBg = rawBg.replace( /["'\\\n\r]/g, '' );
			el.style.backgroundImage = `url("${safeBg}")`;
		}
	} );

	// =========================================================================
	// 3. News Ticker Dynamic Speed & Pause/Resume (Hover & Keyboard Focus)
	// =========================================================================
	const ticker = document.querySelector( '.dnt-news-ticker-section' );
	if ( ticker ) {
		const speed = parseInt( ticker.getAttribute( 'data-ticker-speed' ), 10 );
		const track = ticker.querySelector( '.dnt-ticker-track' );
		if ( track && speed >= 5 && speed <= 120 ) {
			track.style.animationDuration = `${speed}s`;
		}

		const pauseTicker = () => ticker.classList.add( 'is-paused' );
		const resumeTicker = () => ticker.classList.remove( 'is-paused' );

		ticker.addEventListener( 'mouseenter', pauseTicker );
		ticker.addEventListener( 'mouseleave', resumeTicker );
		ticker.addEventListener( 'focusin', pauseTicker );
		ticker.addEventListener( 'focusout', resumeTicker );
	}

	// =========================================================================
	// 4. Portal Login Role Tabs & Date-of-Birth Sync
	// =========================================================================
	const loginForm = document.getElementById( 'dnt-portal-login-form' );
	if ( loginForm ) {
		const roleInput = document.getElementById( 'selected_role' );
		const idLabel = document.getElementById( 'id-label' );
		const idInput = document.getElementById( 'id-input' );
		const dobDay = document.getElementById( 'dob_day' );
		const dobMonth = document.getElementById( 'dob_month' );
		const dobYear = document.getElementById( 'dob_year' );
		const hiddenPwd = document.getElementById( 'formatted_birth_date' );
		const roleButtons = document.querySelectorAll( '.dnt-role-tab-btn, .tab-btn' );
		const defaultPlaceholder = idInput ? idInput.getAttribute( 'placeholder' ) || '' : '';
		const dobAlertMsg = loginForm.getAttribute( 'data-dob-alert' ) || '';

		const syncDob = () => {
			if ( dobDay && dobMonth && dobYear && hiddenPwd ) {
				hiddenPwd.value = ( dobDay.value && dobMonth.value && dobYear.value )
					? `${dobYear.value}-${dobMonth.value}-${dobDay.value}`
					: '';
			}
		};

		[ dobDay, dobMonth, dobYear ].forEach( ( sel ) => {
			if ( sel ) {
				sel.addEventListener( 'change', syncDob );
			}
		} );

		roleButtons.forEach( ( btn ) => {
			btn.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				const role = btn.getAttribute( 'data-role' ) === 'guardian' ? 'guardian' : 'student';

				roleButtons.forEach( ( b ) => {
					const isSelected = b === btn;
					b.classList.toggle( 'active', isSelected );
					b.classList.toggle( 'is-active', isSelected );
					b.setAttribute( 'aria-selected', isSelected ? 'true' : 'false' );
				} );

				if ( roleInput ) {
					roleInput.value = role;
				}

				if ( idLabel && idInput ) {
					if ( role === 'guardian' ) {
						idLabel.textContent = idLabel.dataset.guardianLabel || idLabel.textContent;
						idInput.placeholder = idInput.dataset.guardianPlaceholder || '';
						idInput.setAttribute( 'inputmode', 'tel' );
					} else {
						idLabel.textContent = idLabel.dataset.studentLabel || idLabel.textContent;
						idInput.placeholder = idInput.dataset.studentPlaceholder || defaultPlaceholder;
						idInput.setAttribute( 'inputmode', 'text' );
					}
				}
			} );
		} );

		loginForm.addEventListener( 'submit', ( e ) => {
			syncDob();
			if ( hiddenPwd && ! hiddenPwd.value ) {
				e.preventDefault();
				if ( dobAlertMsg ) {
					window.alert( dobAlertMsg );
				}
			}
		} );
	}

	// =========================================================================
	// 5. Language Switcher Client Cookie Sync
	// =========================================================================
	document.querySelectorAll( '.dnt-lang-btn[data-lang]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', () => {
			const lang = btn.getAttribute( 'data-lang' );
			if ( lang === 'bn' || lang === 'en' ) {
				const secureFlag = window.location.protocol === 'https:' ? ';Secure' : '';
				document.cookie = `dnt_active_lang=${lang};path=/;max-age=2592000;SameSite=Lax${secureFlag}`;
			}
		} );
	} );

	// =========================================================================
	// 6. Contact Form Feedback & Reset
	// =========================================================================
	const contactForm = document.querySelector( '.dnt-contact-form' );
	const contactFeedback = document.querySelector( '.dnt-contact-feedback' );
	if ( contactForm && contactFeedback ) {
		contactForm.addEventListener( 'submit', ( e ) => {
			if ( contactForm.getAttribute( 'action' ) === '#' ) {
				e.preventDefault();
				const fallbackNotice = contactFeedback.getAttribute( 'data-fallback-notice' ) || '';
				if ( fallbackNotice !== '' ) {
					contactFeedback.className = 'dnt-contact-feedback is-notice';
					contactFeedback.textContent = fallbackNotice;
				}
			}
		} );

		contactForm.addEventListener( 'reset', () => {
			contactFeedback.className = 'dnt-contact-feedback';
			contactFeedback.textContent = '';
		} );
	}

	// =========================================================================
	// 7. Gallery Album Lightbox Modal
	// =========================================================================
	const albumModal = document.getElementById( 'dntAlbumModal' );
	if ( albumModal ) {
		const isEn = albumModal.getAttribute( 'data-is-en' ) === 'true';
		const emptyAlertMsg = albumModal.getAttribute( 'data-empty-alert' ) || '';
		const blankImg = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

		const toBnDigits = ( str ) => String( str ).replace( /[0-9]/g, ( d ) => '০১২৩৪৫৬৭৮৯'[ d ] );
		const fmtNum = ( n ) => ( isEn ? String( n ) : toBnDigits( n ) );
		const isSafeUrl = ( url ) => /^(https?:\/\/|\/|\.\/|\.\.\/)/i.test( String( url || '' ).trim() );

		const backdrop = albumModal.querySelector( '.dnt-popup-backdrop' );
		const closeBtn = document.getElementById( 'dntPopupClose' );
		const titleEl = document.getElementById( 'dntPopupTitle' );
		const imgEl = document.getElementById( 'dntPopupImg' );
		const captionEl = document.getElementById( 'dntSlideCaption' );
		const counterEl = document.getElementById( 'dntSlideCounter' );
		const prevBtn = document.getElementById( 'dntSlidePrev' );
		const nextBtn = document.getElementById( 'dntSlideNext' );

		let albumPhotos = [];
		let currentIdx = 0;

		const renderSlide = () => {
			if ( albumPhotos.length === 0 ) {
				return;
			}
			const item = albumPhotos[ currentIdx ];
			const rawUrl = typeof item === 'string' ? item : ( item.url || '' );
			const cap = typeof item === 'object' && item.caption ? String( item.caption ) : '';

			if ( imgEl ) {
				imgEl.src = isSafeUrl( rawUrl ) ? rawUrl : blankImg;
			}
			if ( captionEl ) {
				captionEl.textContent = cap;
			}
			if ( counterEl ) {
				counterEl.textContent = `${fmtNum( currentIdx + 1 )} / ${fmtNum( albumPhotos.length )}`;
			}
		};

		const hideModal = () => {
			albumModal.classList.remove( 'is-visible' );
			albumModal.setAttribute( 'aria-hidden', 'true' );
			if ( imgEl ) {
				imgEl.src = blankImg;
			}
			if ( captionEl ) {
				captionEl.textContent = '';
			}
			document.body.style.overflow = '';
		};

		document.querySelectorAll( '.dnt-open-album' ).forEach( ( elem ) => {
			elem.addEventListener( 'click', ( e ) => {
				e.preventDefault();
				e.stopPropagation();

				const albumTitle = elem.getAttribute( 'data-title' ) || '';
				const photosAttr = elem.getAttribute( 'data-photos' ) || '[]';

				try {
					albumPhotos = JSON.parse( photosAttr );
				} catch ( err ) {
					albumPhotos = [];
				}

				if ( ! Array.isArray( albumPhotos ) || albumPhotos.length === 0 ) {
					if ( emptyAlertMsg ) {
						window.alert( emptyAlertMsg );
					}
					return;
				}

				currentIdx = 0;
				if ( titleEl ) {
					titleEl.textContent = albumTitle;
				}
				renderSlide();

				albumModal.classList.add( 'is-visible' );
				albumModal.setAttribute( 'aria-hidden', 'false' );
				document.body.style.overflow = 'hidden';
			} );
		} );

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', hideModal );
		}
		if ( backdrop ) {
			backdrop.addEventListener( 'click', hideModal );
		}
		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', ( e ) => {
				e.stopPropagation();
				if ( albumPhotos.length > 0 ) {
					currentIdx = ( currentIdx - 1 + albumPhotos.length ) % albumPhotos.length;
					renderSlide();
				}
			} );
		}
		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', ( e ) => {
				e.stopPropagation();
				if ( albumPhotos.length > 0 ) {
					currentIdx = ( currentIdx + 1 ) % albumPhotos.length;
					renderSlide();
				}
			} );
		}

		document.addEventListener( 'keydown', ( e ) => {
			if ( ! albumModal.classList.contains( 'is-visible' ) ) {
				return;
			}
			if ( e.key === 'Escape' ) {
				hideModal();
			} else if ( e.key === 'ArrowLeft' && prevBtn ) {
				prevBtn.click();
			} else if ( e.key === 'ArrowRight' && nextBtn ) {
				nextBtn.click();
			}
		} );
	}

	// =========================================================================
	// 8. Unified Print Trigger (Single Notice, Routine & Printable Views)
	// =========================================================================
	document.querySelectorAll( '#dntPrintNoticeBtn, .dnt-btn-print, [data-dnt-print]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			window.print();
		} );
	} );

	// =========================================================================
	// 9. Portal Dashboard Tab Navigation (Guardian & Student Dashboards)
	// =========================================================================
	const dashboardNavItems = document.querySelectorAll( '.dnt-wc-nav-item' );
	const dashboardPanes = document.querySelectorAll( '.dnt-wc-pane' );

	if ( dashboardNavItems.length > 0 && dashboardPanes.length > 0 ) {
		const switchDashboardTab = ( targetId ) => {
			const safeSelector = window.CSS && typeof window.CSS.escape === 'function'
				? window.CSS.escape( targetId )
				: targetId.replace( /["\\]/g, '' );
			const intendedNav = document.querySelector( `.dnt-wc-nav-item[data-target="${safeSelector}"]` );
			const intendedPane = document.getElementById( targetId );
			if ( ! intendedNav || ! intendedPane ) {
				return;
			}

			dashboardNavItems.forEach( ( item ) => {
				item.classList.remove( 'is-active' );
				const link = item.querySelector( 'a' );
				if ( link ) {
					link.setAttribute( 'aria-selected', 'false' );
				}
			} );

			dashboardPanes.forEach( ( pane ) => {
				pane.classList.remove( 'is-active' );
			} );

			intendedNav.classList.add( 'is-active' );
			const activeLink = intendedNav.querySelector( 'a' );
			if ( activeLink ) {
				activeLink.setAttribute( 'aria-selected', 'true' );
			}
			intendedPane.classList.add( 'is-active' );

			window.scrollTo( {
				top: Math.max( 0, intendedPane.offsetTop - 100 ),
				behavior: 'smooth',
			} );
		};

		dashboardNavItems.forEach( ( nav ) => {
			nav.addEventListener( 'click', ( e ) => {
				const target = nav.getAttribute( 'data-target' );
				if ( target ) {
					e.preventDefault();
					switchDashboardTab( target );
				}
			} );
		} );

		document.querySelectorAll( '.dnt-wc-quick-link[data-destination], [data-wc-target]' ).forEach( ( el ) => {
			el.addEventListener( 'click', ( e ) => {
				const destination = el.getAttribute( 'data-destination' ) || el.getAttribute( 'data-wc-target' );
				if ( destination ) {
					e.preventDefault();
					switchDashboardTab( destination );
				}
			} );
		} );
	}

	// =========================================================================
	// 10. Student Result Marksheet Modal
	// =========================================================================
	const openResultModal = ( modalId ) => {
		const modal = document.getElementById( modalId );
		if ( modal ) {
			modal.classList.add( 'dnt-modal-open' );
			modal.setAttribute( 'aria-hidden', 'false' );
			document.body.style.overflow = 'hidden';
		}
	};

	const closeResultModal = ( modal ) => {
		if ( modal ) {
			modal.classList.remove( 'dnt-modal-open' );
			modal.setAttribute( 'aria-hidden', 'true' );
			document.body.style.overflow = '';
		}
	};

	document.addEventListener( 'click', ( e ) => {
		const openTrigger = e.target.closest( '[data-open-modal]' );
		if ( openTrigger ) {
			e.preventDefault();
			const targetModalId = openTrigger.getAttribute( 'data-open-modal' );
			if ( targetModalId ) {
				openResultModal( targetModalId );
			}
			return;
		}

		const closeTrigger = e.target.closest( '[data-close-modal]' );
		if ( closeTrigger ) {
			e.preventDefault();
			const modal = closeTrigger.closest( '.dnt-res-modal' );
			closeResultModal( modal );
			return;
		}

		if ( e.target.classList && e.target.classList.contains( 'dnt-res-modal' ) ) {
			closeResultModal( e.target );
		}
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' ) {
			const openedModal = document.querySelector( '.dnt-res-modal.dnt-modal-open' );
			if ( openedModal ) {
				closeResultModal( openedModal );
			}
		}
	} );

	// =========================================================================
	// 11. Card, Table Row & Timeline Active States
	// =========================================================================
	const bindExclusiveSelection = ( selector, className, skipSelector ) => {
		const items = document.querySelectorAll( selector );
		if ( items.length === 0 ) {
			return;
		}
		items.forEach( ( item ) => {
			item.addEventListener( 'click', () => {
				if ( skipSelector && item.querySelector( skipSelector ) ) {
					return;
				}
				items.forEach( ( el ) => el.classList.remove( className ) );
				item.classList.add( className );
			} );
		} );
	};

	bindExclusiveSelection( '.dnt-gb-card', 'is-selected' );
	bindExclusiveSelection( '.dnt-exam-card', 'is-active' );
	bindExclusiveSelection( '.dnt-table tbody tr', 'is-selected' );
	bindExclusiveSelection( '.dnt-routine-table tbody tr', 'is-selected', '.dnt-empty-schedule' );
	bindExclusiveSelection( '.dnt-timeline-item', 'is-active' );

	// =========================================================================
	// 12. Routine Class Filter & Day Tabs Matrix Rowspan Controller
	// =========================================================================
	const classSelect = document.getElementById( 'dnt-class-select' );
	const filterForm = document.getElementById( 'dnt-routine-filter-form' );
	if ( classSelect && filterForm ) {
		classSelect.addEventListener( 'change', () => {
			filterForm.submit();
		} );
	}

	const tabBtns = document.querySelectorAll( '.dnt-tab-btn' );
	const matrixRows = document.querySelectorAll( '#dnt-routine-matrix-body tr[data-day]' );

	const rebuildDayCells = ( selectedDay ) => {
		const groups = {};
		matrixRows.forEach( ( row ) => {
			const day = row.getAttribute( 'data-day' );
			if ( selectedDay === 'all-days' || day === selectedDay ) {
				row.style.display = '';
				if ( ! groups[ day ] ) {
					groups[ day ] = [];
				}
				groups[ day ].push( row );
			} else {
				row.style.display = 'none';
			}
		} );

		matrixRows.forEach( ( row ) => {
			const oldCell = row.querySelector( '.dnt-dynamic-day-cell' );
			if ( oldCell ) {
				oldCell.remove();
			}
		} );

		Object.keys( groups ).forEach( ( day ) => {
			const rows = groups[ day ];
			if ( ! rows || rows.length === 0 ) {
				return;
			}
			const label = rows[ 0 ].getAttribute( 'data-day-label' ) || day;
			const td = document.createElement( 'td' );
			td.className = 'dnt-day-name dnt-dynamic-day-cell';
			td.rowSpan = rows.length;
			const strong = document.createElement( 'strong' );
			strong.textContent = label;
			td.appendChild( strong );
			rows[ 0 ].insertBefore( td, rows[ 0 ].firstChild );
		} );
	};

	if ( matrixRows.length > 0 ) {
		rebuildDayCells( 'all-days' );
	}

	tabBtns.forEach( ( btn ) => {
		btn.addEventListener( 'click', () => {
			tabBtns.forEach( ( b ) => b.classList.remove( 'active' ) );
			btn.classList.add( 'active' );
			rebuildDayCells( btn.getAttribute( 'data-day' ) || 'all-days' );
		} );
	} );

	// =========================================================================
	// 13. Exam Result AJAX Search & Reset Controller
	// =========================================================================
	const resultSection = document.querySelector( '.dnt-result-section' );
	const resultForm = document.getElementById( 'dnt-ajax-result-form' );
	const resultContainer = document.getElementById( 'dnt-ajax-result-container' );

	if ( resultSection && resultForm && resultContainer ) {
		const ajaxUrl = resultSection.getAttribute( 'data-ajax-url' ) || '';
		const nonce = resultSection.getAttribute( 'data-nonce' ) || '';
		const msgSelect = resultSection.getAttribute( 'data-msg-select' ) || '';
		const msgLoading = resultSection.getAttribute( 'data-msg-loading' ) || '';
		const msgNotFound = resultSection.getAttribute( 'data-msg-not-found' ) || '';
		const msgConnErr = resultSection.getAttribute( 'data-msg-conn-err' ) || '';
		const msgIdleInfo = resultSection.getAttribute( 'data-msg-idle-info' ) || '';

		const searchBtn = document.getElementById( 'dnt-btn-search' );
		const resetBtn = document.getElementById( 'dnt-btn-reset' );
		const btnText = searchBtn ? searchBtn.querySelector( '.btn-text' ) : null;
		const btnSpinner = searchBtn ? searchBtn.querySelector( '.btn-spinner' ) : null;

		const setSearchLoading = ( isLoading ) => {
			if ( searchBtn ) {
				searchBtn.disabled = isLoading;
			}
			if ( btnText ) {
				btnText.classList.toggle( 'dnt-hidden', isLoading );
			}
			if ( btnSpinner ) {
				btnSpinner.classList.toggle( 'dnt-hidden', ! isLoading );
			}
		};

		resultForm.addEventListener( 'submit', ( e ) => {
			e.preventDefault();

			const examEl = document.getElementById( 'result-exam' );
			const classEl = document.getElementById( 'result-class' );
			const sectionEl = document.getElementById( 'result-section' );
			const rollEl = document.getElementById( 'student-roll' );

			const examId = examEl ? examEl.value : '';
			const className = classEl ? classEl.value : '';
			const sectionName = sectionEl ? sectionEl.value : '';
			const rollNo = rollEl ? rollEl.value : '';

			if ( ! examId || ! className ) {
				if ( msgSelect ) {
					window.alert( msgSelect );
				}
				return;
			}

			setSearchLoading( true );
			resultContainer.innerHTML = `<div class="dnt-result-loading"><i class="fa-solid fa-spinner fa-spin fa-2x dnt-result-loading-icon" aria-hidden="true"></i><p class="dnt-result-loading-text">${msgLoading}</p></div>`;

			const bodyData = new URLSearchParams();
			bodyData.append( 'action', 'dnt_fetch_exam_results' );
			bodyData.append( 'nonce', nonce );
			bodyData.append( 'exam_id', examId );
			bodyData.append( 'class_name', className );
			bodyData.append( 'section_name', sectionName );
			bodyData.append( 'roll_no', rollNo );

			fetch( ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
				},
				body: bodyData.toString(),
			} )
				.then( ( res ) => res.json() )
				.then( ( response ) => {
					if ( response && response.success && response.data && response.data.html ) {
						resultContainer.innerHTML = response.data.html;
					} else {
						const errorMsg = ( response && response.data && response.data.message ) ? response.data.message : msgNotFound;
						resultContainer.innerHTML = `<div class="dnt-alert dnt-alert-warning"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> ${errorMsg}</div>`;
					}
				} )
				.catch( ( error ) => {
					const errText = error && error.message ? error.message : String( error );
					resultContainer.innerHTML = `<div class="dnt-alert dnt-alert-danger"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> ${msgConnErr} ${errText}</div>`;
				} )
				.finally( () => {
					setSearchLoading( false );
				} );
		} );

		if ( resetBtn ) {
			resetBtn.addEventListener( 'click', () => {
				resultContainer.innerHTML = `<div class="dnt-alert dnt-alert-info"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> ${msgIdleInfo}</div>`;
			} );
		}
	}
} );