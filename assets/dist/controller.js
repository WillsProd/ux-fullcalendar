import { Controller } from "@hotwired/stimulus";
import Toastify from "toastify-js";
export default class extends Controller {
  static values = {
    options: Object,
    eventActions: Object,
    enabledPlugins: Array,
  };

  static pluginMap = {
    dayGrid:
      "https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/index.global.min.js",
    timeGrid:
      "https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.8/index.global.min.js",
    interaction:
      "https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.8/index.global.min.js",
    list: "https://cdn.jsdelivr.net/npm/@fullcalendar/list@6.1.8/index.global.min.js",
    rrule:
      "https://cdn.jsdelivr.net/npm/@fullcalendar/rrule@6.1.8/index.global.min.js",
  };

  async connect() {
    try {
      await this.loadFullCalendar();
      await this.loadPlugins();
      await this.loadToastifyCSS();

      this.initializeCalendar();
    } catch (error) {
      console.error("Error initializing calendar:", error);
    }

    const link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css";
    document.head.appendChild(link);
  }

  async loadFullCalendar() {
    if (window.FullCalendar && window.FullCalendar.Calendar) {
      return;
    }

    if (!window.FullCalendar) {
      window.FullCalendar = {};
    }

    await this.loadScript(
      "https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/index.global.min.js"
    );
  }

  loadScript(url) {
    return new Promise((resolve, reject) => {
      if (document.querySelector(`script[src="${url}"]`)) {
        resolve();
        return;
      }

      const script = document.createElement("script");
      script.src = url;
      script.async = true;
      script.onload = resolve;
      script.onerror = () => reject(new Error(`Unable to load ${url}`));
      document.head.appendChild(script);
    });
  }

  async loadPlugins() {
    const enabledPlugins = this.enabledPluginsValue || [];
    const loadPromises = [];

    for (const pluginName of enabledPlugins) {
      if (this.constructor.pluginMap[pluginName]) {
        loadPromises.push(
          this.loadScript(this.constructor.pluginMap[pluginName])
        );
      } else {
        console.warn(`Unsupported plugin: ${pluginName}`);
      }
    }

    await Promise.all(loadPromises);
    return enabledPlugins.filter(
      (plugin) => this.constructor.pluginMap[plugin]
    );
  }

  async loadToastifyCSS() {
    const link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css";
    document.head.appendChild(link);
  }

  initializeCalendar() {
    const Calendar = window.FullCalendar.Calendar;
    const payload = this.optionsValue;

    const calendarConfig = {
      ...payload,
      ...(this.isPluginEnabled("interaction")
        ? {
            eventDrop: (info) => this.handleEventDrop(info),
            eventResize: (info) => this.handleEventResize(info),
          }
        : {}),
    };

    this.calendar = new Calendar(this.element, calendarConfig);
    this.calendar.render();
  }

  isPluginEnabled(pluginName) {
    return (
      this.enabledPluginsValue.includes(pluginName) &&
      window.FullCalendar[this.getPluginGlobalName(pluginName)]
    );
  }

  getPluginGlobalName(pluginName) {
    const pluginGlobalNames = {
      dayGrid: "DayGrid",
      timeGrid: "TimeGrid",
      interaction: "Interaction",
      list: "List",
      rrule: "RRule",
    };
    return pluginGlobalNames[pluginName] || pluginName;
  }

  async handleEventDrop(info) {
    if (!this.eventActionsValue?.eventDropUrl) {
      console.warn("URL for eventDrop not configured");
      return;
    }

    try {
      const response = await this.sendEventUpdate(
        this.eventActionsValue.eventDropUrl,
        info,
        "Error moving event"
      );

      this.showSuccessToast(
        response.message || "Event successfully moved"
      );
    } catch (error) {
      info.revert();
      this.showErrorToast("Error moving event");
    }
  }

  async handleEventResize(info) {
    if (!this.eventActionsValue?.eventResizeUrl) {
      console.warn("URL for eventResize not configured");
      return;
    }

    try {
      const response = await this.sendEventUpdate(
        this.eventActionsValue.eventResizeUrl,
        info,
        "Error resizing event"
      );

      this.showSuccessToast(
        response.message || "Event successfully resized"
      );
    } catch (error) {
      info.revert();
      this.showErrorToast("Error resizing event");
    }
  }

  async sendEventUpdate(url, info, errorMessage) {
    const response = await fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
      body: JSON.stringify({
        eventId: info.event.id,
        newStart: info.event.start.toISOString(),
        newEnd: info.event.end ? info.event.end.toISOString() : null,
        oldStart: info.oldEvent.start.toISOString(),
        oldEnd: info.oldEvent.end ? info.oldEvent.end.toISOString() : null,
      }),
    });

    if (!response.ok) {
      throw new Error(errorMessage);
    }

    return await response.json();
  }

  showSuccessToast(message) {
    Toastify({
      text: message,
      duration: 3000,
      close: true,
      gravity: "top",
      position: "right",
      stopOnFocus: true,
      style: {
        background: "linear-gradient(to right, #00b09b, #96c93d)",
      },
    }).showToast();
  }

  showErrorToast(message) {
    Toastify({
      text: message,
      duration: 5000,
      close: true,
      gravity: "top",
      position: "right",
      stopOnFocus: true,
      style: {
        background: "linear-gradient(to right, #ff5f6d, #ffc371)",
      },
    }).showToast();
  }

  disconnect() {
    if (this.calendar) {
      this.calendar.destroy();
      this.calendar = null;
    }
  }
}
