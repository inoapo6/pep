<div>
    <div class="calender-main mx-auto">
        <div class="left-panel d-flex flex-column">
            <a href="{{route('agent.home',['agent' => AGENT_INFO['slug']])}}" type="button" class="back-btn" aria-label="Back">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="3" class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 8H1m0 0l6-6m-6 6l6 6" />
                </svg>
            </a>
            <div class="profile-info mt-2">
                <div class="small-muted">{{AGENT_INFO['name']}}</div>
                <h1>Help with JazzHR</h1>
            </div>
            <div>
                <div class="info-row">
                    <svg style="width: 20px;height: 20px" data-id="details-item-icon" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg" role="img">
                        <path d="M.5 5a4.5 4.5 0 1 0 9 0 4.5 4.5 0 1 0-9 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M5 3.269V5l1.759 2.052" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span>15 min</span>
                </div>
                <div class="info-row">
                    <svg style="width: 20px;height: 20px" data-testid="web-conference-icon" data-id="details-item-icon" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg" role="img">
                        <path d="M7.192 3.731V2.5a1 1 0 0 0-1-1H1.5a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h4.692a1 1 0 0 0 1-1V6.269l1.573.839a.5.5 0 0 0 .735-.441V3.333a.5.5 0 0 0-.735-.441Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span>Web conferencing details provided upon confirmation.</span>
                </div>
            </div>
            <div class="mt-auto d-flex justify-content-between small muted">
                <a href="javascript:void(0)" class="text-primary text-decoration-none">Cookie settings</a>
                <a href="javascript:void(0)" class="text-muted text-decoration-none">Report abuse</a>
            </div>
        </div>
        <!-- Right Panel -->
        <div class="right-panel">
            <div class="calender-panel">
                <h2>Select a Date & Time</h2>
                <div class="right-header">
                    <div class="calendar-nav">
                        <button id="prevMonth" type="button" aria-label="Previous Month">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <div id="monthYear" style="font-weight: 300;color: #0a2540   "></div>
                        <button id="nextMonth" type="button" aria-label="Next Month">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="weekday-labels" aria-hidden="true">
                    <div>MON</div>
                    <div>TUE</div>
                    <div>WED</div>
                    <div>THU</div>
                    <div>FRI</div>
                    <div>SAT</div>
                    <div>SUN</div>
                </div>
                <div class="dates-grid" id="datesGrid" role="list" aria-label="Calendar Dates"></div>
                <p style="padding: 0;margin: 0;font-weight:bold;">Time zone</p>
                <div class="timezone" tabindex="0" aria-haspopup="listbox" role="combobox" aria-expanded="false" aria-label="Select Time Zone">
                    <i class="bi bi-globe-asia-australia"></i>
                    <select id="timezoneSelect" class="form-select form-select-sm" aria-label="Time zone selection" style="width:auto; border:none; background:transparent; padding:0;">
                    </select>
                </div>
            </div>
            <div class="time-panel">
                <div id="selectedDateLabel" >Sunday, August 31</div>
                <div id="selectedTimeContainer" class="selected-time-container" style="display:none;">
                    <div id="selectedTime" class="time-slot selected"></div>
                    <button id="btnNext" class="btn-next" type="button">Next</button>
                </div>
                <div class="time-slots-container" id="timeSlotsContainer" aria-label="Available Time Slots" role="list"></div>
            </div>
        </div>
    </div>
</div>
@script
<script>
    $(function() {
        // Variables
        const weekdays = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
        const locale = 'en-US';
        // Time format helper
        function formatTime(date) {
            // format to 12h am/pm with lowercase
            return date.toLocaleTimeString(locale, {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            }).toLowerCase();
        }
        // Calendar variables and state
        let currentDate = new Date();
        currentDate.setHours(0, 0, 0, 0);
        let selectedDate = new Date(currentDate);
        let selectedTimeSlot = null;
        // Generate month & year header
        function updateMonthYear() {
            let options = {
                year: 'numeric',
                month: 'long'
            };
            $('#monthYear').text(currentDate.toLocaleDateString(locale, options));
        }
        // Generate calendar dates grid
        // JavaScript
        function generateCalendar() {
            const datesGrid = $('#datesGrid');
            datesGrid.empty();
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            // First day of month
            const firstDay = new Date(year, month, 1);
            const jsFirstDayWeekday = firstDay.getDay(); // 0-6 (Sunday-Saturday)
            const startDayIndex = (jsFirstDayWeekday === 0) ? 6 : jsFirstDayWeekday - 1;
            // Add placeholders for days before the first day
            for (let i = 0; i < startDayIndex; i++) {
                datesGrid.append(`
			<div></div>`);
            }
            // Generate each date
            for (let day = 1; day <= new Date(year, month + 1, 0).getDate(); day++) {
                const thisDate = new Date(year, month, day);
                const isDisabled = thisDate < today;
                const isActive = thisDate.getTime() === selectedDate.getTime();
                const activeClass = isActive ? 'active' : '';
                const disabledClass = isDisabled ? 'disabled' : '';
                const tabindex = isDisabled ? '' : 'tabindex="0"';
                datesGrid.append(`
			<div role="listitem" ${tabindex} class="date-item ${activeClass} ${disabledClass}" data-date="${thisDate.toISOString()}">${day}</div>`);
            }
        }
        // Update selected date label in header
        function updateSelectedDateLabel() {
            let options = {
                weekday: 'long',
                year: undefined,
                month: 'long',
                day: 'numeric'
            };
            $('#selectedDateLabel').text(selectedDate.toLocaleDateString(locale, options));
        }

        function generateTimeSlots() {
            const container = $('#timeSlotsContainer');
            container.empty();
            let startTime = new Date(selectedDate);
            startTime.setHours(0, 0, 0, 0);
            // Generate 15 min increments
            let slotsCount = 96; // 24h * 4
            for (let i = 0; i < slotsCount; i++) {
                let slotDate = new Date(startTime.getTime() + i * 15 * 60000);
                let timeFormatted = formatTime(slotDate);
                container.append(`<div><button type="button" class="time-slot" data-time="${timeFormatted}">${timeFormatted}</button><div><div style="transition: opacity 400ms, transform 400ms; transform: none; opacity: 1;"></div></div></div>`);
            }
        }

        function populateTimeZones() {
            const select = $('#timezoneSelect');
            const timeZones = [{
                value: "Asia/Dhaka",
                label: "Asia/Dhaka"
            }, {
                value: "America/New_York",
                label: "America/New_York"
            }, {
                value: "Europe/London",
                label: "Europe/London"
            }, {
                value: "Asia/Tokyo",
                label: "Asia/Tokyo"
            }, {
                value: "Australia/Sydney",
                label: "Australia/Sydney"
            }];
            timeZones.forEach(tz => {
                let option = `
			<option value="${tz.value}">${tz.label}</option>`;
                select.append(option);
            });
            // Set default to Asia/Dhaka
            select.val('Asia/Dhaka');
            updateTimeZoneLabel();
        }

        function updateTimeZoneLabel() {
            const tzSelect = $('#timezoneSelect');
            const tzString = tzSelect.val();
            let now = new Date();
            // Use Intl to get offset
            try {
                const offsetMinutes = -(new Date(now.toLocaleString('en-US', {
                    timeZone: tzString
                })).getTimezoneOffset());
                let hours = Math.floor(Math.abs(offsetMinutes) / 60);
                let minutes = Math.abs(offsetMinutes) % 60;
                let sign = offsetMinutes >= 0 ? '+' : '-';
                let formattedOffset = `UTC${sign}${String(hours).padStart(2,'0')}:${String(minutes).padStart(2,'0')}`;
                // We won't update visible text here to keep original format as in screenshot, but could do so.
            } catch (e) {
                // ignore errors
            }
        }
        $('#datesGrid').on('click keypress', '.date-item', function(e) {
            if (e.type === 'click' || (e.type === 'keypress' && (e.key === 'Enter' || e.key === ' '))) {
                const newDate = new Date($(this).data('date'));
                selectedDate = newDate;
                selectedTimeSlot = null;
                $('.date-item').removeClass('active');
                $(this).addClass('active');
                updateSelectedDateLabel();
                generateTimeSlots();
                $('#selectedTimeContainer').hide();
                $('#timeSlotsContainer').show();
                $('.calender-main').addClass('is-date');
            }
        });
        $('#prevMonth').on('click', function() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            updateMonthYear();
            generateCalendar();
        });
        $('#nextMonth').on('click', function() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            updateMonthYear();
            generateCalendar();
        });
        // Time slot selection
        $('#timeSlotsContainer').on('click keypress', '.time-slot', function(e) {
            if (e.type === 'click' || (e.type === 'keypress' && (e.key === 'Enter' || e.key === ' '))) {
                // $('.time-slot').removeClass('selected');
                // $(this).addClass('selected');
                // selectedTimeSlot = $(this).data('time');
                // $('#selectedTime').text(selectedTimeSlot);
                // $('#selectedTimeContainer').show();
                // // Scroll selected into view if necessary
                // // Commented out because container always scrollable but better UX could be added
                e.preventDefault();
                $('.time-slot').each(function (){
                    $(this).parent('div').removeClass('next__button');
                    $(this).parent('div').find('div > div').empty();
                });
                $(this).parent('div').addClass('next__button');
                $(this).parent('div').find('div > div').append('<button class="btn-next">Next</button>');
            }
        });
        // Next button click
        $('#btnNext').on('click', function() {
            alert(`You selected ${selectedDate.toLocaleDateString()} at ${selectedTimeSlot}. Proceeding to next step.`);
        });
        // Timezone select change
        $('#timezoneSelect').on('change', function() {
            updateTimeZoneLabel();
        });
        // Initialization
        function init() {
            updateMonthYear();
            generateCalendar();
            updateSelectedDateLabel();
            generateTimeSlots();
            populateTimeZones();
        }
        init();
    });
</script>
@endscript
