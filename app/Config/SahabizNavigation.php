<?php

namespace Config;

class SahabizNavigation
{
    public static function all(): array
    {
        return [
            'Business Configuration' => [
                'Company Management', 'Outlet Management', 'Business Configuration',
                'Brand Management', 'Brand', 'Restaurant Configuration', 'Currency Management',
                'Numbering Configuration', 'General Settings', 'Document Settings',
                'Integartion Settings', 'User Management', 'Audit Management',
            ],
            'Product & Menu Management' => [
                'Product Management', 'Product Category', 'Menu Category', 'Menu Group',
                'Product Variant', 'Product Modifier', 'Add-ons Management', 'Combo Management',
                'Recipe Management', 'Product Pricing', 'Menu Availability', 'Menu Display',
                'Menu Promotion', 'Menu Engineering',
            ],
            'Point of Sales (Cashier)' => [
                'POS Dashboard', 'New Transaction', 'Dine In', 'Take Away', 'Delivery Order',
                'Quick Order', 'Table Order', 'Split Bill', 'Merge Bill', 'Hold Transaction',
                'Resume Transaction', 'Discount Management', 'Payment', 'Multiple Payment',
                'Refund Management', 'Void Transaction', 'Reprint Receipt', 'Cash Drawer',
                'Cash In / Cash Out', 'Shift Management', 'Cash Reconciliation', 'Sales History',
            ],
            'Table & Floor Management' => [
                'Floor Management', 'Table Management', 'Table Status', 'Table Assignment',
                'Table Transfer', 'Table Merge', 'Table Split', 'Table Reservation', 'Waiting List',
                'Guest Management', 'Dining Duration', 'Table History', 'Table Performance',
            ],
            'Kitchen Management System' => [
                'Kitchen Dashboard', 'Kitchen Display System', 'Kitchen Station', 'Order Queue',
                'Order Priority', 'Food Preparation', 'Cooking Management', 'Beverage Preparation',
                'Order Timing', 'Quality Control', 'Food Presentation', 'Order Dispatch',
                'Kitchen Waste', 'Kitchen Performance', 'Kitchen Checklist', 'Kitchen Equipment',
            ],
            'Recipe & Food Cost Management' => [
                'Recipe Master', 'Recipe Ingredients', 'Recipe Instructions', 'Recipe Version',
                'Portion Management', 'Yield Management', 'Ingredient Substitution',
                'Food Cost Calculation', 'Beverage Costing', 'Packaging Cost', 'Waste Calculation',
                'Recipe Nutrition', 'Recipe Profitability',
            ],
            'Inventory & Stock Management' => [
                'Inventory Dashboard', 'Item Master', 'Item Category', 'Unit Management',
                'Warehouse Management', 'Stock In', 'Stock Out', 'Stock Transfer',
                'Stock Adjustment', 'Stock Opname', 'Stock Card', 'Stock Ledger', 'Batch Management',
                'Expiry Management', 'FIFO / FEFO', 'Minimum Stock', 'Maximum Stock',
                'Reorder Management', 'Waste Management', 'Spoilage Management', 'Stock Alert',
                'Inventory Valuation', 'Inventory Audit',
            ],
            'Purchasing & Procurement Management' => [
                'Purchasing Dashboard', 'Purchase Request', 'Purchase Approval', 'Purchase Order',
                'Supplier Quotation', 'Supplier Comparison', 'Goods Receiving', 'Purchase Invoice',
                'Purchase Return', 'Purchase Payment', 'Purchase History', 'Procurement Budget',
                'Purchase Analysis', 'Auto Replenishment',
            ],
            'Supplier & Vendor Management' => [
                'Supplier Master', 'Supplier Category', 'Supplier Contact', 'Supplier Products',
                'Supplier Pricing', 'Supplier Contract', 'Supplier Evaluation', 'Supplier Rating',
                'Supplier Payment', 'Supplier Performance', 'Supplier Documents',
            ],
            'Customer & Relationship Management' => [
                'Customer Dashboard', 'Customer Database', 'Customer Segmentation', 'Customer Profile',
                'Customer Preferences', 'Customer Allergy', 'Customer History', 'Membership Management',
                'Membership Tier', 'Loyalty Program', 'Point Management', 'Reward Management',
                'Voucher Management', 'Birthday Program', 'Customer Feedback', 'Customer Complaint',
                'Customer Satisfaction', 'Customer Retention', 'Customer Lifetime Value',
                'Customer Analytics',
            ],
            'Online Ordering & Digital Commerce' => [
                'Digital Menu', 'QR Code Menu', 'QR Ordering', 'Website Ordering', 'Mobile Ordering',
                'Self Service Kiosk', 'WhatsApp Ordering', 'Order Management', 'Delivery Management',
                'Pickup Management', 'Delivery Zones', 'Delivery Fee', 'Delivery Tracking',
                'Order Status', 'Third Party Integration', 'Online Payment', 'Online Order Analytics',
            ],
            'Delivery & Order Fulfillment' => [
                'Delivery Dashboard', 'Delivery Order', 'Courier Management', 'Courier Assignment',
                'Delivery Zones', 'Delivery Routing', 'Delivery Tracking', 'Delivery Proof',
                'Failed Delivery', 'Delivery Returns', 'Delivery Performance', 'Delivery Reports',
            ],
            'Promotion, Marketing & Campaign' => [
                'Marketing Dashboard', 'Campaign', 'Discount', 'Happy Hour', 'Buy 1 Get 1',
                'Bundle Promotion', 'Voucher', 'Coupon', 'Loyalty', 'Birthday', 'Seasonal',
                'Referral Program', 'Influencer', 'Social Media Content', 'Email Marketing',
                'WhatsApp Marketing', 'Campaign Analytics',
            ],
            'Human Resources & Employee Management' => [
                'HR Dashboard', 'Employee', 'Department', 'Position', 'Employee Level',
                'Employment Status', 'Employee Contract', 'Recruitment', 'Applicant', 'Attendance',
                'Face Attendance', 'GPS Attendance', 'Shift Management', 'Shift Scheduling', 'Leave',
                'Overtime', 'Payroll', 'Income', 'Deduction', 'Payslip', 'Employee Performance',
                'Training', 'Employee Evaluation', 'Resignation', 'Employee Documents',
            ],
            'Finance & Accounting' => [
                'Finance Dashboard', 'Chart of Accounts', 'General Ledger', 'Journal Entry', 'Cash',
                'Bank', 'Cash In', 'Cash Out', 'Accounts Receivable', 'Accounts Payable', 'Expense',
                'Revenue', 'Petty Cash', 'Bank Reconciliation', 'Tax', 'Fixed Assets', 'Depreciation',
                'Budget', 'Profit & Loss', 'Balance Sheet', 'Cash Flow Statement',
                'Outlet Profitability', 'Financial Closing', 'Financial Audit',
            ],
            'Maintenance & Asset Management' => [
                'Asset Dashboard', 'Asset Management', 'Kitchen Equipment', 'POS Equipment',
                'Furniture Management', 'Asset Assignment', 'Maintenance Schedule',
                'Maintenance Request', 'Maintenance History', 'Repair Management',
                'Vendor Maintenance',
            ],
            'Quality Control, Food Safety & Hygiene' => [
                'QC Dashboard', 'Food Quality Control', 'Beverage Quality Control',
                'Ingredient Inspection', 'Temperature Monitoring', 'Food Safety Checklist',
                'Kitchen Hygiene', 'Staff Hygiene', 'Cleaning Schedule', 'Pest Control',
                'Waste Disposal', 'Incident Management', 'Customer Complaint', 'Corrective Action',
                'QC Audit',
            ],
            'Report & Business Intellegence' => [
                'Executive Dashboard', 'Sales Reports', 'Product Reports', 'Category Reports',
                'Payment Reports', 'Cashier Reports', 'Shift Reports', 'Table Reports',
                'Reservation Reports', 'Kitchen Reports', 'Food Cost Reports', 'Inventory Reports',
                'Stock Movement', 'Purchasing Reports', 'Supplier Reports', 'Customer Reports',
                'Loyalty Reports', 'Marketing Reports', 'Delivery Reports', 'HR Reports',
                'Payroll Reports', 'Expense Reports', 'Profit & Loss Reports', 'Outlet Performance',
                'Franchise Reports', 'Custom Reports',
            ],
            'Autopilot Intelligent F&B Assistant' => [
                'AI Dashboard', 'AI Assistant', 'AI Copilot', 'AI Autopilot', 'AI Recommendations',
                'AI Insights', 'AI Predictions', 'AI Alerts', 'AI Tasks', 'AI Decision Center',
                'AI Activity Log', 'AI Configuration', 'AI Knowledge Base', 'AI Feedback',
                'AI Menu Recommendation', 'AI Recipe Generator', 'AI Sales Forecasting',
                'AI Inventory Autopilot', 'AI Dynamic Pricing', 'AI Customer Intelligence',
                'AI Kitchen Autopilot', 'AI Financial Intelligence', 'AI Marketing Autopilot',
                'AI Business Advisor', 'AI Automation Center',
            ],
            'Notification & Communication Center' => [
                'Notification Dashboard', 'System Notifications', 'POS Notifications',
                'Kitchen Notifications', 'Inventory Notifications', 'Purchasing Notifications',
                'Finance Notifications', 'HR Notifications', 'AI Notifications', 'WhatsApp Gateway',
                'Email Gateway', 'SMS Gateway', 'Push Notifications', 'Notification Templates',
                'Notification History',
            ],
            'Franchise & Multi Outlet' => [
                'Franchise Dashboard', 'Brand Management', 'Franchise Partner', 'Franchise Outlet',
                'Franchise Agreement', 'Franchise Fee', 'Royalty Management', 'Central Kitchen',
                'Central Warehouse', 'Central Purchasing', 'Inter-Outlet Transfer',
                'Standard Operating Procedure', 'Outlet Benchmarking', 'Franchise Audit',
                'Franchise Royalty Reports',
            ],
            'Security, User Role & Permission' => [
                'User', 'Role', 'Permission', 'Outlet Access', 'Department Access', 'Approval',
                'Login History', 'Activity Log', 'Audit Trail', 'Session Management',
                'Password Policy', 'Two-Factor Authentication', 'Data Backup', 'Data Recovery',
                'API Security', 'AI Permission',
            ],
        ];
    }
}
