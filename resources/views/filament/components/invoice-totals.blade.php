<div class="bg-gray-50 p-4 rounded-lg">
    <div class="space-y-2">
        <div class="flex justify-between items-center">
            <span class="text-sm font-medium text-gray-600">Subtotal:</span>
            <span class="text-sm font-semibold">${{ number_format($subtotal, 2) }}</span>
        </div>
        
        <div class="flex justify-between items-center">
            <span class="text-sm font-medium text-gray-600">Tax:</span>
            <span class="text-sm font-semibold">${{ number_format($tax, 2) }}</span>
        </div>
        
        <hr class="border-gray-300">
        
        <div class="flex justify-between items-center">
            <span class="text-base font-bold text-gray-900">Total:</span>
            <span class="text-lg font-bold text-blue-600">${{ number_format($total, 2) }}</span>
        </div>
    </div>
</div>
