// api.js - Placeholders for future Laravel API calls

const GlobalShipAPI = {
    // Auth
    login: async (credentials) => {
        console.log('API call to /api/login', credentials);
        return { success: true, token: 'mock_token' };
    },
    register: async (userData) => {
        console.log('API call to /api/register', userData);
        return { success: true };
    },
    
    // Tracking
    trackShipment: async (trackingNumber) => {
        console.log(`API call to /api/track/${trackingNumber}`);
        // For now, use mock data
        return mockTrackingData[trackingNumber] || null;
    },

    // Cost Calculation
    calculateCost: async (data) => {
        console.log('API call to /api/calculate', data);
        // For now, use mock logic
        return calculateMockCost(data.from, data.to, data.weight, data.parcelType, data.deliveryType);
    },

    // Contact
    submitContact: async (messageData) => {
        console.log('API call to /api/contact', messageData);
        return { success: true };
    }
};

// Bind UI actions to mock API logic
document.addEventListener('DOMContentLoaded', () => {
    
    // Calculator Logic
    const calcForm = document.getElementById('calcForm');
    const calcResult = document.getElementById('calcResult');
    if (calcForm && calcResult) {
        calcForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                from: document.getElementById('calcFrom').value,
                to: document.getElementById('calcTo').value,
                weight: document.getElementById('calcWeight').value,
                parcelType: document.getElementById('calcType').value,
                deliveryType: document.getElementById('calcDelivery').value
            };
            
            const result = await GlobalShipAPI.calculateCost(data);
            
            document.getElementById('calcPriceOutput').innerText = `$${result.cost}`;
            document.getElementById('calcTimeOutput').innerText = result.time;
            
            calcResult.classList.add('show');
        });
    }

    // Tracking Logic
    const trackForm = document.getElementById('trackForm');
    const trackResult = document.getElementById('trackResult');
    const trackInput = document.getElementById('trackingNumber');
    
    if (trackForm && trackResult) {
        trackForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const trackingNumber = trackInput.value.trim();
            if(!trackingNumber) return;

            const data = await GlobalShipAPI.trackShipment(trackingNumber);
            
            if (data) {
                let html = `
                    <span class="status-badge ${data.statusClass}">${data.status}</span>
                    <p><strong>Tracking Number:</strong> ${trackingNumber}</p>
                    <p><strong>Estimated Delivery:</strong> ${data.estimatedDelivery}</p>
                    <div class="timeline">
                `;
                
                data.history.forEach(item => {
                    html += `
                        <div class="timeline-item ${item.active ? 'active' : ''}">
                            <div class="timeline-date">${item.date}</div>
                            <div class="timeline-desc">${item.desc}</div>
                        </div>
                    `;
                });
                html += `</div>`;
                trackResult.innerHTML = html;
                trackResult.classList.add('show');
            } else {
                trackResult.innerHTML = `<p style="color: red;">Tracking number not found. Try GS123456789</p>`;
                trackResult.classList.add('show');
            }
        });
    }
});
