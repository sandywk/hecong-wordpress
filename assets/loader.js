(() => {
	const channelId = document.currentScript?.dataset.hecongChannelId;
	const sdkUrl = 'https://assets.aihecong.com/sdk/hecong.js';
	const sdkId = 'hecong-live-chat-sdk';

	if (!channelId) {
		return;
	}

	function mountChat() {
		if (document.getElementById(sdkId)) {
			return;
		}

		for (const script of document.querySelectorAll('script[src]')) {
			try {
				const source = new URL(script.src, document.baseURI);
				if (source.origin + source.pathname === sdkUrl) {
					return;
				}
			} catch {
				// An invalid URL from another script does not affect this embed.
			}
		}

		const script = document.createElement('script');
		script.id = sdkId;
		script.async = true;
		script.src = sdkUrl;
		script.dataset.channelId = channelId;
		document.body.appendChild(script);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mountChat, { once: true });
	} else {
		mountChat();
	}
})();
