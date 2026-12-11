// Mock Data for GlobalShip

const mockTrackingData = {
    'GS123456789': {
        status: 'In Transit',
        statusClass: 'status-intransit',
        estimatedDelivery: 'Oct 25, 2026',
        history: [
            { date: 'Oct 22, 2026 - 08:30 AM', desc: 'Out for delivery', active: true },
            { date: 'Oct 21, 2026 - 14:15 PM', desc: 'Arrived at local facility - New York', active: false },
            { date: 'Oct 20, 2026 - 09:00 AM', desc: 'Departed origin facility - London', active: false },
            { date: 'Oct 19, 2026 - 10:30 AM', desc: 'Shipment info received', active: false }
        ]
    },
    'GS987654321': {
        status: 'Delivered',
        statusClass: 'status-delivered',
        estimatedDelivery: 'Delivered on Oct 15, 2026',
        history: [
            { date: 'Oct 15, 2026 - 14:20 PM', desc: 'Delivered to recipient', active: true },
            { date: 'Oct 15, 2026 - 07:10 AM', desc: 'Out for delivery', active: false },
            { date: 'Oct 13, 2026 - 11:45 AM', desc: 'Customs clearance completed', active: false }
        ]
    }
};

const calculateMockCost = (from, to, weight, parcelType, deliveryType) => {
    let basePrice = 20; // Base cost
    let weightCost = parseFloat(weight) * 5; // $5 per kg
    
    let typeMultiplier = 1;
    if (parcelType === 'commercial') typeMultiplier = 1.5;
    if (parcelType === 'document') typeMultiplier = 0.5;

    let deliveryMultiplier = 1;
    if (deliveryType === 'express') deliveryMultiplier = 2;
    if (deliveryType === 'sea') deliveryMultiplier = 0.6;

    const totalCost = (basePrice + weightCost) * typeMultiplier * deliveryMultiplier;
    
    // Estimate Time
    let time = "5-7 Business Days";
    if (deliveryType === 'express') time = "2-3 Business Days";
    if (deliveryType === 'sea') time = "15-30 Business Days";

    return {
        cost: totalCost.toFixed(2),
        time: time
    };
};
