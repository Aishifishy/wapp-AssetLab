/**
 * Compatibility Layer - Standardized Global Functions
 * 
 * This module provides a consistent interface between bundled JS and inline blade scripts.
 * 
 * PATTERN:
 * 1. All functions are defined globally at module load time
 * 2. Page-specific implementations can register themselves via window.registerXYZ()
 * 3. Functions check for registered implementations first, then fall back to defaults
 * 4. All URLs are relative to avoid mixed content issues
 */

// Immediate console log to verify this file loads
console.warn('🔧 [COMPATIBILITY] Loading global interface...');

// Utility to read CSRF token
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

// Registry for page-specific implementations
const pageImplementations = {
    displayAvailabilityResult: null,
    viewReservationDetails: null
};

// Registration functions - pages can call these to register their implementations
window.registerDisplayAvailabilityResult = function(fn) {
    pageImplementations.displayAvailabilityResult = fn;
    console.log('🔧 [COMPATIBILITY] displayAvailabilityResult registered');
};

window.registerViewReservationDetails = function(fn) {
    pageImplementations.viewReservationDetails = fn;
    console.log('🔧 [COMPATIBILITY] viewReservationDetails registered');
};

// =============================================================================
// EQUIPMENT AVAILABILITY CHECK
// =============================================================================
window.checkAvailability = async function(equipmentId = null) {
    try {
        // Attempt to locate form fields
        const equipmentInput = document.getElementById('equipment_id');
        const fromInput = document.getElementById('requested_from');
        const untilInput = document.getElementById('requested_until');
        const checkBtn = document.getElementById('checkAvailabilityBtn');

        // Use passed id if available
        if (equipmentId && equipmentInput) {
            equipmentInput.value = equipmentId;
        }

        const finalEquipmentId = equipmentInput?.value || equipmentId;
        const fromDate = fromInput?.value;
        const untilDate = untilInput?.value;

        if (!finalEquipmentId || !fromDate || !untilDate) {
            console.warn('checkAvailability: missing inputs', { finalEquipmentId, fromDate, untilDate });
            return;
        }

        if (checkBtn) {
            checkBtn.disabled = true;
            const originalText = checkBtn.textContent;
            checkBtn.textContent = 'Checking...';
            
            try {
                const res = await fetch('/equipment/check-availability', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({
                        equipment_id: finalEquipmentId,
                        requested_from: fromDate,
                        requested_until: untilDate
                    })
                });

                console.log('Response status:', res.status);
                console.log('Response content-type:', res.headers.get('content-type'));
                
                const responseText = await res.text();
                console.log('Response body (first 500 chars):', responseText.substring(0, 500));
                
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('JSON parse error. Response was:', responseText);
                    alert('Server error: The server did not return valid data. Check console for details.');
                    return;
                }

                // Use registered page implementation if available, otherwise use fallback
                if (pageImplementations.displayAvailabilityResult) {
                    pageImplementations.displayAvailabilityResult(data);
                } else {
                    console.warn('🔧 [COMPATIBILITY] No page implementation registered, using fallback');
                    displayAvailabilityFallback(data);
                }
            } catch (err) {
                console.error('checkAvailability error', err);
            } finally {
                checkBtn.disabled = false;
                checkBtn.textContent = originalText || 'Check Availability';
            }
        }
    } catch (e) {
        console.error('checkAvailability error', e);
    }
};

// Fallback display function for availability results
function displayAvailabilityFallback(data) {
    const statusDiv = document.getElementById('availabilityStatus');
    if (!statusDiv) return;
    
    statusDiv.classList.remove('hidden');
    
    if (data.available) {
        statusDiv.innerHTML = `
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">Equipment Available</h3>
                        <div class="mt-1 text-sm text-green-700">
                            The equipment is available for your requested time period.
                        </div>
                    </div>
                </div>
            </div>
        `;
    } else {
        statusDiv.innerHTML = `
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Equipment Not Available</h3>
                        <div class="mt-1 text-sm text-yellow-700">
                            ${data.message || 'The equipment is not available for the requested time period.'}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
}

console.warn('🔧 [COMPATIBILITY] checkAvailability registered');

// =============================================================================
// LABORATORY RESERVATION DETAILS
// =============================================================================
window.viewReservationDetails = async function(reservationId) {
    try {
        if (!reservationId) return;
        
        // Use registered page implementation if available
        if (pageImplementations.viewReservationDetails) {
            pageImplementations.viewReservationDetails(reservationId);
            return;
        }
        
        console.warn('🔧 [COMPATIBILITY] No page implementation registered, using fallback');
        
        const modal = document.getElementById('viewDetailsModal');
        const modalContent = document.getElementById('modalContent') || document.getElementById('modal-content');

        if (modal) modal.classList.remove('hidden');
        if (modalContent) {
            modalContent.innerHTML = `
                <div class="text-center py-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="mt-2 text-gray-500">Loading details...</p>
                </div>
            `;
        }

        // Use relative URL to avoid mixed content issues
        const url = `/admin/laboratory/reservation/${reservationId}/details`;
        const res = await fetch(url, { 
            headers: { 
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken()
            } 
        });
        
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();

        // Build a simple detail view
        if (modalContent) {
            modalContent.innerHTML = `
                <div class="max-h-96 overflow-y-auto">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <h5 class="text-lg font-medium text-gray-900">Reservation #${data.id}</h5>
                        <p class="text-sm text-gray-500">Submitted ${data.created_at}</p>
                    </div>
                    <div class="mt-4 p-4 bg-white rounded-lg">
                        <pre class="whitespace-pre-wrap text-sm text-gray-700">${JSON.stringify(data, null, 2)}</pre>
                    </div>
                </div>
            `;
        }
    } catch (err) {
        console.error('viewReservationDetails error', err);
        const modalContent = document.getElementById('modalContent') || document.getElementById('modal-content');
        if (modalContent) {
            modalContent.innerHTML = '<p class="text-gray-500">Error loading reservation details. Please try again.</p>';
        }
    }
};

console.warn('🔧 [COMPATIBILITY] viewReservationDetails registered');
console.warn('🔧 [COMPATIBILITY] ✅ All global functions loaded!');
console.log('🔧 [COMPATIBILITY] Pages can register implementations via:');
console.log('   - window.registerDisplayAvailabilityResult(fn)');
console.log('   - window.registerViewReservationDetails(fn)');

export default {};
