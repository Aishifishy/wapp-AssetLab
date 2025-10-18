/**
 * Laboratory Real-time Updates
 * 
 * Manages real-time updates for laboratory schedules and reservations
 * Preserves UI state (week offset, view type, filters)
 * Updates content without full page refresh
 */

class LaboratoryRealTime {
    constructor(options = {}) {
        this.options = {
            pollInterval: options.pollInterval || 30000, // 30 seconds
            debug: options.debug || false,
            laboratoryId: options.laboratoryId || null,
            isAdminView: options.isAdminView || false,
            weekOffset: options.weekOffset || 0,
            ...options
        };
        
        this.isPolling = false;
        this.pollTimer = null;
        this.lastUpdate = null;
        this.currentView = null; // 'calendar' or 'table'
        this.weekOffset = this.options.weekOffset;
        
        this.init();
    }
    
    init() {
        this.log('Initializing laboratory real-time updates');
        
        // Detect current view
        this.detectCurrentView();
        
        // Listen for view changes
        this.setupViewChangeListeners();
        
        // Listen for week navigation
        this.setupWeekNavigationListeners();
        
        // Handle page visibility
        this.setupVisibilityHandler();
    }
    
    detectCurrentView() {
        const calendarContent = document.getElementById('calendar-content');
        const tableContent = document.getElementById('table-content') || document.getElementById('tabular-content');
        
        if (calendarContent && !calendarContent.classList.contains('hidden')) {
            this.currentView = 'calendar';
        } else if (tableContent && !tableContent.classList.contains('hidden')) {
            this.currentView = 'table';
        } else {
            this.currentView = 'calendar'; // default
        }
        
        this.log('Current view:', this.currentView);
    }
    
    setupViewChangeListeners() {
        // Listen for view toggle buttons
        const viewButtons = document.querySelectorAll('[id*="view"]');
        viewButtons.forEach(button => {
            button.addEventListener('click', () => {
                setTimeout(() => this.detectCurrentView(), 100);
            });
        });
    }
    
    setupWeekNavigationListeners() {
        // Intercept week navigation to use AJAX instead of page reload
        const prevWeekBtn = document.getElementById('prev-week-btn');
        const nextWeekBtn = document.getElementById('next-week-btn');
        const currentWeekBtn = document.querySelector('a[href*="Current Week"]');
        
        if (prevWeekBtn) {
            prevWeekBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.navigateWeek(-1);
            });
        }
        
        if (nextWeekBtn) {
            nextWeekBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.navigateWeek(1);
            });
        }
        
        // Note: Current Week button still does full page reload to reset all filters
    }
    
    setupVisibilityHandler() {
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && this.isPolling) {
                this.log('Page visible - checking for updates');
                this.poll();
            }
        });
    }
    
    start() {
        if (this.isPolling) {
            this.stop();
        }
        
        this.isPolling = true;
        this.log('Starting real-time polling');
        
        // Initial poll
        this.poll();
        
        // Set up regular polling
        this.pollTimer = setInterval(() => {
            if (!document.hidden) {
                this.poll();
            }
        }, this.options.pollInterval);
        
        return this;
    }
    
    stop() {
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
        }
        this.isPolling = false;
        this.log('Stopped polling');
    }
    
    async poll() {
        try {
            const params = new URLSearchParams({
                laboratory_id: this.options.laboratoryId || '',
                week: this.weekOffset,
                last_update: this.lastUpdate || '',
                ajax: 1
            });
            
            const endpoint = this.options.isAdminView 
                ? '/admin/comlab/calendar/check-updates'
                : '/laboratory/check-updates';
            
            const response = await fetch(`${endpoint}?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.has_updates) {
                this.log('Updates detected, refreshing content');
                await this.refreshContent();
                this.lastUpdate = data.timestamp;
                
                // Show notification
                this.showUpdateNotification(data.changes);
            }
            
        } catch (error) {
            this.log('Poll error:', error);
        }
    }
    
    async refreshContent() {
        try {
            const params = new URLSearchParams({
                laboratory_id: this.options.laboratoryId || '',
                week: this.weekOffset,
                ajax: 1
            });
            
            const endpoint = this.options.isAdminView 
                ? '/admin/comlab/calendar'
                : `/laboratory/${this.options.laboratoryId}`;
            
            const response = await fetch(`${endpoint}?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            const html = await response.text();
            
            // Update only the schedule content, preserving view state
            await this.updateScheduleContent(html);
            
            this.log('Content refreshed successfully');
            
        } catch (error) {
            this.log('Refresh error:', error);
        }
    }
    
    async updateScheduleContent(html) {
        // Create temporary container to parse new HTML
        const temp = document.createElement('div');
        temp.innerHTML = html;
        
        // Update table view content
        const newTableContent = temp.querySelector('#table-content') || temp.querySelector('#tabular-content');
        const oldTableContent = document.getElementById('table-content') || document.getElementById('tabular-content');
        
        if (newTableContent && oldTableContent) {
            // Preserve scroll position
            const scrollPos = oldTableContent.scrollTop;
            oldTableContent.innerHTML = newTableContent.innerHTML;
            oldTableContent.scrollTop = scrollPos;
        }
        
        // Update calendar view content
        const newCalendarContent = temp.querySelector('#calendar-content');
        const oldCalendarContent = document.getElementById('calendar-content');
        
        if (newCalendarContent && oldCalendarContent) {
            const scrollPos = oldCalendarContent.scrollTop;
            oldCalendarContent.innerHTML = newCalendarContent.innerHTML;
            oldCalendarContent.scrollTop = scrollPos;
        }
        
        // Update statistics/summary if present
        this.updateStatistics(temp);
        
        // Re-detect view after update
        this.detectCurrentView();
    }
    
    updateStatistics(tempContainer) {
        // Update counts, summaries, etc.
        const selectors = [
            '.text-lg.font-semibold', // Statistics
            '[data-stat]', // Data attributes
            '.badge', // Status badges
        ];
        
        selectors.forEach(selector => {
            const newElements = tempContainer.querySelectorAll(selector);
            const oldElements = document.querySelectorAll(selector);
            
            newElements.forEach((newEl, index) => {
                if (oldElements[index]) {
                    oldElements[index].textContent = newEl.textContent;
                }
            });
        });
    }
    
    async navigateWeek(direction) {
        this.weekOffset += direction;
        this.log(`Navigating to week offset: ${this.weekOffset}`);
        
        // Update button states
        this.updateNavigationButtons();
        
        // Refresh content for new week
        await this.refreshContent();
        
        // Update URL without reload
        this.updateURL();
    }
    
    updateNavigationButtons() {
        const prevBtn = document.getElementById('prev-week-btn');
        const nextBtn = document.getElementById('next-week-btn');
        const weekDisplay = document.getElementById('week-display');
        
        // Update current week badge visibility
        const currentWeekBadge = document.querySelector('.bg-blue-100.text-blue-800');
        if (currentWeekBadge) {
            currentWeekBadge.style.display = this.weekOffset === 0 ? 'inline-flex' : 'none';
        }
        
        // Disable prev button if at current week
        if (prevBtn) {
            prevBtn.disabled = this.weekOffset === 0;
            prevBtn.classList.toggle('opacity-50', this.weekOffset === 0);
            prevBtn.classList.toggle('cursor-not-allowed', this.weekOffset === 0);
        }
    }
    
    updateURL() {
        const url = new URL(window.location);
        if (this.weekOffset === 0) {
            url.searchParams.delete('week');
        } else {
            url.searchParams.set('week', this.weekOffset);
        }
        window.history.pushState({}, '', url);
    }
    
    showUpdateNotification(changes) {
        // Create or update notification badge
        let notification = document.getElementById('realtime-update-notification');
        
        if (!notification) {
            notification = document.createElement('div');
            notification.id = 'realtime-update-notification';
            notification.className = 'fixed top-20 right-4 z-50 max-w-sm';
            document.body.appendChild(notification);
        }
        
        const changeText = this.formatChanges(changes);
        
        notification.innerHTML = `
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg shadow-lg animate-slide-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-blue-800">Schedule Updated</p>
                        <p class="mt-1 text-xs text-blue-700">${changeText}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" 
                            class="ml-3 flex-shrink-0 text-blue-400 hover:text-blue-600">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
    
    formatChanges(changes) {
        if (!changes) return 'New updates available';
        
        const parts = [];
        if (changes.new_reservations > 0) {
            parts.push(`${changes.new_reservations} new reservation(s)`);
        }
        if (changes.updated_schedules > 0) {
            parts.push(`${changes.updated_schedules} schedule(s) modified`);
        }
        if (changes.cancelled_reservations > 0) {
            parts.push(`${changes.cancelled_reservations} reservation(s) cancelled`);
        }
        
        return parts.length > 0 ? parts.join(', ') : 'Schedule updated';
    }
    
    log(message, ...args) {
        if (this.options.debug) {
            console.log(`[LaboratoryRealTime] ${message}`, ...args);
        }
    }
}

// Make globally available
window.LaboratoryRealTime = LaboratoryRealTime;

// Auto-initialize if on laboratory schedule pages
document.addEventListener('DOMContentLoaded', function() {
    const isLabSchedulePage = 
        window.location.pathname.includes('/laboratory') && 
        (document.getElementById('calendar-content') || document.getElementById('tabular-content'));
    
    if (isLabSchedulePage) {
        // Extract laboratory ID from URL
        const pathParts = window.location.pathname.split('/');
        const labIdIndex = pathParts.indexOf('laboratory') + 1;
        const laboratoryId = pathParts[labIdIndex] ? parseInt(pathParts[labIdIndex]) : null;
        
        // Get week offset from URL
        const urlParams = new URLSearchParams(window.location.search);
        const weekOffset = parseInt(urlParams.get('week')) || 0;
        
        // Determine if admin view
        const isAdminView = window.location.pathname.includes('/admin/');
        
        // Initialize real-time updates
        const labRealtime = new LaboratoryRealTime({
            debug: true,
            laboratoryId: laboratoryId,
            weekOffset: weekOffset,
            isAdminView: isAdminView,
            pollInterval: 30000 // 30 seconds
        });
        
        // Start polling
        labRealtime.start();
        
        // Store globally for debugging
        window.laboratoryRealtime = labRealtime;
        
        console.log('✅ Laboratory real-time updates initialized', {
            laboratoryId,
            weekOffset,
            isAdminView
        });
    }
});

export default LaboratoryRealTime;
