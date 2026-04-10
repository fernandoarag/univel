"use strict";

class ConsoleLogger {
	success(message, data = null) {
		console.info(`%c✅ ${message}`, "color: #00FF73;font-weight:bold", data || "");
	}

	info(message, data = null) {
		console.info(`%c☑️ ${message}`, "color: #00BFFF;font-weight:bold", data || "");
	}

	warn(message, data = null) {
		console.warn(`%c${message}`, "color: white;font-weight:bold", data || "");
	}

	error(message, error) {
		console.error(`%c❌ ${message}`, "background:white; color: red; font-weight: bold;", error || "");
	}
}

export const logger = new ConsoleLogger();
