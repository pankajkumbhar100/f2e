(function ($) {
	'use strict';

	function updateScanStats(data) {
		$('#bld-stat-entries').text(data.entriesTotal || 0);
		$('#bld-stat-posts-scanned').text(data.postsScanned || 0);
		$('#bld-stat-posts-total').text(data.postsTotal || 0);
		if (data.stats) {
			$('#bld-stat-links-total').text(data.stats.links_total || 0);
			$('#bld-stat-links-working').text(data.stats.links_working || 0);
			$('#bld-stat-links-broken').text(data.stats.links_broken || 0);
			$('#bld-stat-links-unverified').text(data.stats.links_unverified || 0);
		}
		if (typeof data.progress !== 'undefined') {
			$('#bld-scan-progress-bar').css('width', data.progress + '%');
		}
	}

	function setPhase(text) {
		$('#bld-scan-phase').text(text);
	}

	function formatPhase(base, data) {
		if (data.status === 'scanning' && data.postsTotal) {
			return base + ' ' + (data.postsScanned || 0) + ' / ' + data.postsTotal + ' posts';
		}
		if (data.status === 'verifying' && data.verifyTotal) {
			return base + ' ' + (data.verifyDone || 0) + ' / ' + data.verifyTotal + ' URLs';
		}
		return base;
	}

	function ajax(action, data) {
		data = data || {};
		data.action = action;
		data.nonce = bldAdmin.nonce;
		return $.post(bldAdmin.ajaxUrl, data);
	}

	function ajaxErrorMessage(xhr) {
		var m = bldAdmin.strings.errorGeneric;
		if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
			return xhr.responseJSON.data.message;
		}
		if (xhr.status === 403) {
			return 'Permission denied or session expired. Reload this page and try again.';
		}
		if (xhr.status === 0) {
			return 'Network error or request timed out.';
		}
		if (xhr.status >= 500) {
			return 'Server error (' + xhr.status + '). Check the PHP error log.';
		}
		return m;
	}

	function runScanPipeline() {
		$('#bld-scan-spinner').addClass('is-active');
		$('#bld-scan-progress-wrap').prop('hidden', false);
		setPhase(bldAdmin.strings.scanning);

		ajax('bld_scan_start')
			.done(function (response) {
				if (!response.success) {
					alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
					return;
				}
				updateScanStats(response.data);
				scanBatchLoop();
			})
			.fail(function (xhr) {
				$('#bld-scan-spinner').removeClass('is-active');
				alert(ajaxErrorMessage(xhr));
			});
	}

	function scanBatchLoop() {
		ajax('bld_scan_batch')
			.done(function (response) {
				if (!response.success) {
					$('#bld-scan-spinner').removeClass('is-active');
					alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
					return;
				}
				updateScanStats(response.data);
				setPhase(formatPhase(bldAdmin.strings.scanning, response.data));
				if (response.data.status === 'scanning') {
					scanBatchLoop();
					return;
				}
				setPhase(formatPhase(bldAdmin.strings.verifying, response.data));
				verifyBatchLoop();
			})
			.fail(function () {
				$('#bld-scan-spinner').removeClass('is-active');
				alert(bldAdmin.strings.errorGeneric);
			});
	}

	function verifyBatchLoop() {
		ajax('bld_scan_verify')
			.done(function (response) {
				if (!response.success) {
					$('#bld-scan-spinner').removeClass('is-active');
					alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
					return;
				}
				updateScanStats(response.data);
				setPhase(formatPhase(bldAdmin.strings.verifying, response.data));
				if (response.data.status === 'verifying') {
					verifyBatchLoop();
					return;
				}
				setPhase(bldAdmin.strings.reporting);
				finishScan();
			})
			.fail(function () {
				$('#bld-scan-spinner').removeClass('is-active');
				alert(bldAdmin.strings.errorGeneric);
			});
	}

	function finishScan() {
		ajax('bld_scan_finish')
			.done(function (response) {
				$('#bld-scan-spinner').removeClass('is-active');
				if (!response.success) {
					alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
					return;
				}
				updateScanStats(response.data);
				setPhase(bldAdmin.strings.scanComplete);
				var $notice = $('#bld-scan-notice');
				$notice.removeClass('notice-error').addClass('notice-success').text(response.data.message).prop('hidden', false);
				if (response.data.downloadUrl) {
					var downloadUrl = response.data.downloadUrl.replace(/&amp;/g, '&');
					$('#bld-download-report').attr('href', downloadUrl);
					$('#bld-download-wrap').prop('hidden', false);
					$('#bld-replace-panel').prop('hidden', false);
				}
			})
			.fail(function () {
				$('#bld-scan-spinner').removeClass('is-active');
				alert(bldAdmin.strings.errorGeneric);
			});
	}

	function replaceBatchLoop() {
		ajax('bld_replace_batch')
			.done(function (response) {
				if (!response.success) {
					$('#bld-replace-spinner').removeClass('is-active');
					alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
					return;
				}
				var d = response.data;
				var pct = d.total ? Math.round((d.processed / d.total) * 100) : 100;
				$('#bld-replace-progress-bar').css('width', pct + '%');
				$('#bld-replace-total').text(d.total);
				$('#bld-replace-success').text(d.success);
				$('#bld-replace-failed').text(d.failed);
				$('#bld-replace-skipped').text(d.skipped);
				if (d.log && d.log.length) {
					$('#bld-replace-log').prop('hidden', false).html(d.log.map(function (line) {
						return $('<div/>').text(line).prop('outerHTML');
					}).join(''));
				}
				if (!d.done) {
					replaceBatchLoop();
					return;
				}
				$('#bld-replace-spinner').removeClass('is-active');
				alert(bldAdmin.strings.replaceDone);
			})
			.fail(function () {
				$('#bld-replace-spinner').removeClass('is-active');
				alert(bldAdmin.strings.errorGeneric);
			});
	}

	function resetUiToInitial() {
		updateScanStats({
			entriesTotal: 0,
			postsScanned: 0,
			postsTotal: 0,
			stats: {
				links_total: 0,
				links_working: 0,
				links_broken: 0,
				links_unverified: 0
			},
			progress: 0
		});
		$('#bld-scan-spinner, #bld-replace-spinner').removeClass('is-active');
		$('#bld-scan-progress-wrap, #bld-replace-progress-wrap').prop('hidden', true);
		$('#bld-scan-progress-bar, #bld-replace-progress-bar').css('width', '0%');
		$('#bld-scan-phase').text('');
		$('#bld-scan-notice').prop('hidden', true).text('');
		$('#bld-download-wrap, #bld-replace-panel').prop('hidden', true);
		$('#bld-replace-stats, #bld-replace-log').prop('hidden', true);
		$('#bld-replace-file').val('');
		$('#bld-replace-total, #bld-replace-success, #bld-replace-failed, #bld-replace-skipped').text('0');
	}

	$(function () {
		resetUiToInitial();

		$('#bld-start-scan').on('click', function (e) {
			e.preventDefault();
			resetUiToInitial();
			runScanPipeline();
		});

		$('#bld-replace-form').on('submit', function (e) {
			e.preventDefault();
			var fileInput = $('#bld-replace-file')[0];
			if (!fileInput.files.length) {
				alert('Please choose an .xlsx file.');
				return;
			}
			var formData = new FormData();
			formData.append('action', 'bld_replace_upload');
			formData.append('nonce', bldAdmin.nonce);
			formData.append('report', fileInput.files[0]);

			$('#bld-replace-spinner').addClass('is-active');
			$('#bld-replace-progress-wrap').prop('hidden', false);
			$('#bld-replace-stats').prop('hidden', false);

			$.ajax({
				url: bldAdmin.ajaxUrl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false
			})
				.done(function (response) {
					if (!response.success) {
						$('#bld-replace-spinner').removeClass('is-active');
						alert(response.data && response.data.message ? response.data.message : bldAdmin.strings.errorGeneric);
						return;
					}
					if (response.data.errors && response.data.errors.length) {
						$('#bld-replace-log').prop('hidden', false).html(
							response.data.errors.map(function (line) {
								return $('<div/>').text(line).prop('outerHTML');
							}).join('')
						);
					}
					replaceBatchLoop();
				})
				.fail(function () {
					$('#bld-replace-spinner').removeClass('is-active');
					alert(bldAdmin.strings.errorGeneric);
				});
		});
	});
})(jQuery);