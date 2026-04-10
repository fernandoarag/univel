"use strict";

import { logger } from "../../../../js/components/logger.js";

export const LOGGER = "[Block] - Start Carreiras / Partners";

class BlockStartCarreiras_Partners {
	#hasError = (message) => {
		throw new Error(`${LOGGER} - ${message}`);
	};

	init = () => {
		// try {
		// } catch (error) {
		// 	this.#hasError(`Error on Initialize: ${error}`);
		// }
	};
}

document.addEventListener("DOMContentLoaded", () => {
	try {
		const block = new BlockStartCarreiras_Partners();
		block.init();

		logger.info(`${LOGGER} - Initialized!`);
	} catch (error) {
		logger.error(`${LOGGER} - Error on Initialize: `, error);
	}
});
