<template>
  <div class="min-h-screen bg-slate-50 flex flex-col font-sans overflow-x-hidden selection:bg-emerald-500 selection:text-white">
    
    <!-- ============================================================== -->
    <!-- CASE A: ADMIN PORTAL (/admin_login or /admin) - ENGLISH ONLY   -->
    <!-- ============================================================== -->
    <div v-if="currentRoute === 'admin'" class="min-h-screen flex flex-col bg-slate-100 pb-16">
      
      <!-- 1. Admin Login & Password Management View -->
      <div v-if="!adminUser" class="min-h-screen flex items-center justify-center p-3 sm:p-6">
        <div class="w-full max-w-sm bg-white rounded-3xl shadow-xl border border-slate-200 p-5 sm:p-8">
          <div class="text-center mb-5">
            <img src="/favicon.svg" alt="Balaji Fresh Mart" class="w-14 h-14 rounded-2xl mx-auto shadow-md shadow-emerald-200 mb-3" />
            <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Balaji Fresh Mart</h1>
            <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider mt-1.5">
              Admin Portal • Gundavadi Hub
            </span>
            <p v-if="adminAuthView === 'login'" class="text-xs text-slate-500 mt-2">
              Sign in to manage categories, products, delivery slots, per-km fees & orders.
            </p>
            <p v-else-if="adminAuthView === 'change_password'" class="text-xs text-slate-500 mt-2">
              Set a secure new password for your admin account.
            </p>
            <p v-else class="text-xs text-slate-500 mt-2">
              Receive a 4-digit OTP on registered admin phone to reset password.
            </p>
          </div>

          <!-- TAB 1: ADMIN LOGIN -->
          <form v-if="adminAuthView === 'login'" @submit.prevent="handleAdminLogin" class="space-y-3.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Admin ID (Phone / Email)</label>
              <input 
                v-model="adminLoginForm.login" 
                type="text" 
                required 
                placeholder="Enter admin mobile number" 
                class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium"
              />
            </div>

            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-bold text-slate-700">Password</label>
                <button 
                  type="button" 
                  @click="adminAuthView = 'forgot_password'; adminForgotError = ''; adminForgotSuccess = ''" 
                  class="text-[11px] text-emerald-700 hover:underline font-bold cursor-pointer"
                >
                  Forgot Password?
                </button>
              </div>
              <input 
                v-model="adminLoginForm.password" 
                type="password" 
                required 
                placeholder="Enter password" 
                class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="adminLoginError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ adminLoginError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="adminLoginLoading"
              class="w-full py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="adminLoginLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Sign In as Admin 🔒</span>
            </button>

            <div class="pt-2 text-center">
              <button 
                type="button" 
                @click="adminAuthView = 'change_password'; adminChangePasswordError = ''; adminChangePasswordSuccess = ''" 
                class="inline-flex items-center gap-1 text-xs text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-xl font-bold cursor-pointer transition-colors"
              >
                <span>🔑</span>
                <span>Change Admin Password</span>
              </button>
            </div>
          </form>

          <!-- TAB 2: CHANGE ADMIN PASSWORD -->
          <form v-else-if="adminAuthView === 'change_password'" @submit.prevent="handleAdminChangePassword" class="space-y-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Admin ID (Phone / Email) *</label>
              <input 
                v-model="adminChangePasswordForm.login" 
                type="text" 
                required 
                placeholder="9999999999" 
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
              <input 
                v-model="adminChangePasswordForm.current" 
                type="password" 
                required 
                placeholder="Enter current password" 
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
              <input 
                v-model="adminChangePasswordForm.new" 
                type="password" 
                required 
                placeholder="Minimum 4 characters" 
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
              <input 
                v-model="adminChangePasswordForm.confirm" 
                type="password" 
                required 
                placeholder="Re-enter new password" 
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="adminChangePasswordError" class="p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-medium">
              {{ adminChangePasswordError }}
            </div>

            <div v-if="adminChangePasswordSuccess" class="p-2.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl font-medium">
              {{ adminChangePasswordSuccess }}
            </div>

            <div class="flex gap-2 pt-1">
              <button 
                type="button" 
                @click="adminAuthView = 'login'" 
                class="flex-1 py-2.5 text-xs font-bold rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 cursor-pointer"
              >
                ← Back
              </button>
              <button 
                type="submit" 
                :disabled="adminChangePasswordLoading"
                class="flex-2 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-md cursor-pointer flex items-center justify-center gap-1.5"
              >
                <span v-if="adminChangePasswordLoading" class="inline-block w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                <span>Save New Password 💾</span>
              </button>
            </div>
          </form>

          <!-- TAB 3: FORGOT PASSWORD (OTP BASED) -->
          <form v-else @submit.prevent="adminForgotForm.otpSent ? handleAdminResetPasswordWithOtp() : handleAdminSendForgotOtp()" class="space-y-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Admin Mobile Number (10 digits) *</label>
              <input 
                v-model="adminForgotForm.phone" 
                type="tel" 
                maxlength="10" 
                :disabled="adminForgotForm.otpSent" 
                required 
                placeholder="9999999999" 
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium disabled:bg-slate-100"
              />
            </div>

            <div v-if="adminForgotForm.otpSent" class="space-y-3 animate-in fade-in">
              <div v-if="adminForgotForm.devOtp" class="p-2 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-800 font-mono text-center">
                🔑 Test OTP: <span class="font-bold text-amber-900">{{ adminForgotForm.devOtp }}</span>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">4-Digit OTP Code *</label>
                <input 
                  v-model="adminForgotForm.otp" 
                  @input="adminForgotForm.otp = adminForgotForm.otp.replace(/\D/g, '').slice(0, 4)"
                  type="text" 
                  inputmode="numeric"
                  pattern="[0-9]*"
                  maxlength="4" 
                  required 
                  placeholder="1234" 
                  class="w-full px-3 py-2 text-xs text-center tracking-widest font-mono font-bold border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
                />
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
                <input 
                  v-model="adminForgotForm.new_password" 
                  type="password" 
                  required 
                  placeholder="Enter new password (min 4 chars)" 
                  class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden"
                />
              </div>
            </div>

            <div v-if="adminForgotError" class="p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-medium">
              {{ adminForgotError }}
            </div>

            <div v-if="adminForgotSuccess" class="p-2.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl font-medium">
              {{ adminForgotSuccess }}
            </div>

            <div class="flex gap-2 pt-1">
              <button 
                type="button" 
                @click="adminAuthView = 'login'" 
                class="flex-1 py-2.5 text-xs font-bold rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 cursor-pointer"
              >
                ← Back
              </button>
              <button 
                type="submit" 
                :disabled="adminForgotLoading"
                class="flex-2 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md cursor-pointer flex items-center justify-center gap-1.5"
              >
                <span v-if="adminForgotLoading" class="inline-block w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                <span>{{ adminForgotForm.otpSent ? 'Reset Password ✅' : 'Send OTP 📩' }}</span>
              </button>
            </div>
          </form>

          <div class="mt-5 pt-4 border-t border-slate-100 text-center">
            <a href="/" class="text-xs text-emerald-700 hover:underline font-bold">
              ← Return to Customer Store
            </a>
          </div>
        </div>
      </div>

      <!-- 2. Admin Dashboard (Orders, Categories, Products, Delivery & Settings) -->
      <div v-else class="flex-1 flex flex-col">
        
        <!-- Clean, 100% Mobile Responsive Admin Header (Fixes Image 1) -->
        <header class="bg-slate-900 text-white sticky top-0 z-40 border-b border-slate-800 shadow-md">
          <div class="max-w-7xl mx-auto px-3 sm:px-6 h-14 flex items-center justify-between gap-2">
            
            <!-- Left: Brand Logo & Admin Tag -->
            <div class="flex items-center gap-2 min-w-0">
              <img src="/favicon.svg" alt="Balaji Fresh Mart" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg shrink-0" />
              <div class="flex items-center gap-1.5 min-w-0">
                <span class="font-black text-sm sm:text-base text-white truncate">Balaji Fresh</span>
                <span class="bg-emerald-500/20 text-emerald-400 text-[9px] font-bold px-1.5 py-0.5 rounded border border-emerald-500/30 shrink-0">
                  ADMIN
                </span>
              </div>
            </div>

            <!-- Right: Touch-friendly Mobile Header Actions -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
              <button 
                @click="openAdminChangePasswordModal" 
                class="bg-slate-800 hover:bg-slate-700 text-amber-300 hover:text-white px-2 py-1 sm:px-2.5 sm:py-1 rounded-lg border border-slate-700 cursor-pointer flex items-center gap-1 text-[11px] sm:text-xs font-semibold"
                title="Change Admin Password"
              >
                <span>🔑</span>
                <span class="hidden md:inline">Password</span>
              </button>

              <a 
                href="/" 
                target="_blank" 
                class="text-[11px] sm:text-xs text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 px-2 py-1 sm:px-2.5 sm:py-1 rounded-lg border border-slate-700 font-semibold inline-flex items-center gap-1"
              >
                <span>Store</span>
                <span class="text-[9px]">↗</span>
              </a>

              <button 
                @click="handleAdminLogout" 
                class="bg-rose-500/20 hover:bg-rose-600 text-rose-300 hover:text-white border border-rose-500/40 text-[11px] sm:text-xs font-bold px-2 py-1 sm:px-2.5 sm:py-1 rounded-lg cursor-pointer transition-colors"
              >
                Logout
              </button>
            </div>
          </div>
        </header>

        <div class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 py-3 sm:py-6">
          
          <!-- Page Header & Action Buttons (Mobile-first Stacking) -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
              <div class="flex items-center gap-2">
                <h1 class="text-base sm:text-xl font-black text-slate-800">Gundavadi Operations & Admin</h1>
                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.2 rounded-full">Rajkot</span>
              </div>
              <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Manage daily orders, route planning, categories, per-km delivery & dynamic slots</p>
            </div>
            
            <div class="flex items-center gap-2 self-start sm:self-auto">
              <button 
                v-if="adminTab === 'categories'"
                @click="openAddCategoryModal" 
                class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-xs font-bold shadow-xs cursor-pointer flex items-center gap-1"
              >
                <span>+ Add Category</span>
              </button>

              <button 
                v-else-if="adminTab === 'products'"
                @click="openAddProductModal" 
                class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-xs font-bold shadow-xs cursor-pointer flex items-center gap-1"
              >
                <span>+ Add Product</span>
              </button>

              <button 
                v-else-if="adminTab === 'orders'"
                @click="openPackingListModal" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-xs font-bold shadow-xs cursor-pointer flex items-center gap-1"
              >
                <span>📋 Packing Checklist</span>
              </button>
            </div>
          </div>

          <!-- Responsive KPIs Grid: All Cards Clickable with Live Counts & Filter Linking -->
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 sm:gap-3 mb-4">
            
            <!-- CARD 1: TOTAL ORDERS (CLICKABLE) -->
            <div 
              @click="filterOrdersByStatus('all')"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'orders' && adminFilterStatus === 'all' ? 'bg-emerald-50/60 border-emerald-500 ring-2 ring-emerald-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300'"
              title="Click to view all orders"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">Total Orders</p>
                <span class="text-[10px] text-emerald-700 font-extrabold bg-emerald-100/70 px-1.5 py-0.2 rounded">All</span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-slate-800">{{ adminOrdersSummary.total_orders || adminOrdersList.length }}</span>
                <span class="text-[9px] text-slate-400 font-bold">કુલ ઓર્ડર</span>
              </div>
              <span class="text-[9px] text-emerald-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

            <!-- CARD 2: PENDING ORDERS (CLICKABLE) -->
            <div 
              @click="filterOrdersByStatus('Pending')"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'orders' && adminFilterStatus === 'Pending' ? 'bg-amber-50/70 border-amber-500 ring-2 ring-amber-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300'"
              title="Click to view pending orders to deliver"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">To Deliver</p>
                <span class="text-[10px] text-amber-800 font-extrabold bg-amber-100 px-1.5 py-0.2 rounded">Pending</span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-amber-600">{{ adminPendingOrdersCount }}</span>
                <span class="text-[9px] text-slate-400 font-bold">બાકી</span>
              </div>
              <span class="text-[9px] text-amber-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

            <!-- CARD 3: EDITED BY CUSTOMER (CLICKABLE) -->
            <div 
              @click="filterOrdersByStatus('Edited')"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'orders' && adminFilterStatus === 'Edited' ? 'bg-blue-50/70 border-blue-500 ring-2 ring-blue-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-blue-300'"
              title="Click to view orders modified by customer"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">Edited by Cust.</p>
                <span class="text-[10px] text-blue-800 font-black bg-blue-100 px-1.5 py-0.2 rounded flex items-center gap-0.5">
                  <span>✏️</span>
                  <span>Edited</span>
                </span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-blue-700">{{ adminEditedOrdersCount }}</span>
                <span class="text-[9px] text-slate-400 font-bold">સુધારેલ</span>
              </div>
              <span class="text-[9px] text-blue-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

            <!-- CARD 4: CANCELLED ORDERS (CLICKABLE) -->
            <div 
              @click="filterOrdersByStatus('Cancelled')"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'orders' && adminFilterStatus === 'Cancelled' ? 'bg-rose-50/70 border-rose-500 ring-2 ring-rose-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-rose-300'"
              title="Click to view cancelled orders"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">Cancelled</p>
                <span class="text-[10px] text-rose-800 font-extrabold bg-rose-100 px-1.5 py-0.2 rounded">Cancel ✕</span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-rose-600">{{ adminCancelledOrdersCount }}</span>
                <span class="text-[9px] text-slate-400 font-bold">રદ થયેલ</span>
              </div>
              <span class="text-[9px] text-rose-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

            <!-- CARD 5: DELIVERED ORDERS (CLICKABLE) -->
            <div 
              @click="filterOrdersByStatus('Delivered')"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'orders' && adminFilterStatus === 'Delivered' ? 'bg-emerald-50/70 border-emerald-500 ring-2 ring-emerald-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-slate-300'"
              title="Click to view delivered orders"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">Delivered</p>
                <span class="text-[10px] text-emerald-800 font-extrabold bg-emerald-100 px-1.5 py-0.2 rounded">Done ✓</span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-emerald-700">{{ adminDeliveredOrdersCount }}</span>
                <span class="text-[9px] text-slate-400 font-bold">ડિલિવર</span>
              </div>
              <span class="text-[9px] text-emerald-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

            <!-- CARD 6: REGISTERED CUSTOMERS (CLICKABLE) -->
            <div 
              @click="adminTab = 'customers'; fetchAdminCustomers()"
              class="p-3 rounded-2xl border transition-all duration-200 cursor-pointer select-none hover:shadow-md hover:-translate-y-0.5 active:scale-98"
              :class="adminTab === 'customers' ? 'bg-purple-50/70 border-purple-500 ring-2 ring-purple-400/50 shadow-sm' : 'bg-white border-slate-200 hover:border-purple-300'"
              title="Click to view customer directory"
            >
              <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold text-slate-500">Customers</p>
                <span class="text-[10px] text-purple-700 font-extrabold bg-purple-100 px-1.5 py-0.2 rounded">Users 👥</span>
              </div>
              <div class="flex items-baseline justify-between mt-1">
                <span class="text-xl sm:text-2xl font-black text-slate-800">{{ adminCustomersList.length }}</span>
                <span class="text-[9px] text-slate-400 font-bold">ગ્રાહકો</span>
              </div>
              <span class="text-[9px] text-purple-700 block mt-1 font-semibold">👉 Click to view</span>
            </div>

          </div>

          <!-- Mobile Responsive Segmented Admin Tabs -->
          <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar scroll-smooth border-b border-slate-200 mb-4 pb-1 text-xs font-bold">
            <button 
              @click="adminTab = 'orders'" 
              :class="adminTab === 'orders' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200'"
              class="py-1.5 px-3 rounded-xl flex items-center gap-1.5 cursor-pointer shrink-0 transition-all select-none"
            >
              <span>📦 Orders & Route Map</span>
              <span :class="adminTab === 'orders' ? 'bg-white text-emerald-800' : 'bg-slate-100 text-slate-700'" class="text-[10px] px-1.5 py-0.2 rounded-full font-black">
                {{ adminOrdersList.length }}
              </span>
            </button>

            <button 
              @click="adminTab = 'categories'" 
              :class="adminTab === 'categories' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200'"
              class="py-1.5 px-3 rounded-xl flex items-center gap-1.5 cursor-pointer shrink-0 transition-all select-none"
            >
              <span>📁 Categories</span>
              <span :class="adminTab === 'categories' ? 'bg-white text-emerald-800' : 'bg-slate-100 text-slate-700'" class="text-[10px] px-1.5 py-0.2 rounded-full font-black">
                {{ adminCategoriesList.length }}
              </span>
            </button>

            <button 
              @click="adminTab = 'products'" 
              :class="adminTab === 'products' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200'"
              class="py-1.5 px-3 rounded-xl flex items-center gap-1.5 cursor-pointer shrink-0 transition-all select-none"
            >
              <span>🥬 Products & Pricing</span>
              <span :class="adminTab === 'products' ? 'bg-white text-emerald-800' : 'bg-slate-100 text-slate-700'" class="text-[10px] px-1.5 py-0.2 rounded-full font-black">
                {{ adminProductsList.length }}
              </span>
            </button>

            <button 
              @click="adminTab = 'customers'; fetchAdminCustomers()" 
              :class="adminTab === 'customers' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200'"
              class="py-1.5 px-3 rounded-xl flex items-center gap-1.5 cursor-pointer shrink-0 transition-all select-none"
            >
              <span>👥 Customers</span>
              <span :class="adminTab === 'customers' ? 'bg-white text-emerald-800' : 'bg-slate-100 text-slate-700'" class="text-[10px] px-1.5 py-0.2 rounded-full font-black">
                {{ adminCustomersList.length }}
              </span>
            </button>

            <button 
              @click="adminTab = 'settings'" 
              :class="adminTab === 'settings' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200'"
              class="py-1.5 px-3 rounded-xl flex items-center gap-1.5 cursor-pointer shrink-0 transition-all select-none"
            >
              <span>⚙️ Settings & OTP</span>
            </button>
          </div>

          <!-- TAB 1: CUSTOMER ORDERS & SMART ROUTE BATCHING -->
          <div v-if="adminTab === 'orders'" class="space-y-3">
            
            <!-- ADVANCED ORDERS FILTER BAR: DATE RANGE, PRESETS, STATUS, SLOTS & SEARCH -->
            <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200 shadow-2xs space-y-3">
              
              <!-- Row 1: Date Range & Quick Presets -->
              <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-xs font-bold text-slate-700 shrink-0">📅 Date Range:</span>
                  <div class="flex items-center gap-1">
                    <input 
                      v-model="adminFilterStartDate" 
                      type="date" 
                      @change="fetchAdminOrders" 
                      class="px-2 py-1 text-xs border border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 outline-hidden"
                      title="From Date"
                    />
                    <span class="text-xs text-slate-400">to</span>
                    <input 
                      v-model="adminFilterEndDate" 
                      type="date" 
                      @change="fetchAdminOrders" 
                      class="px-2 py-1 text-xs border border-slate-300 rounded-xl font-bold bg-slate-50 focus:border-emerald-500 outline-hidden"
                      title="To Date"
                    />
                  </div>

                  <!-- Quick Date Range Presets -->
                  <div class="flex items-center gap-1 flex-wrap">
                    <button 
                      v-for="p in datePresets" 
                      :key="p.label" 
                      @click="applyDatePreset(p)" 
                      :class="activeDatePreset === p.label ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                      class="px-2 py-0.5 rounded-lg text-[10px] font-bold cursor-pointer transition-colors"
                    >
                      {{ p.label }}
                    </button>
                  </div>
                </div>

                <!-- Action buttons for the delivery batch -->
                <div class="flex items-center justify-between sm:justify-end gap-2">
                  <button 
                    @click="openCombinedGoogleRoute"
                    :disabled="filteredAdminOrdersWithCoords.length === 0"
                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 text-white text-xs font-black px-3 py-1.5 rounded-xl shadow-2xs flex items-center gap-1 cursor-pointer"
                    title="Generate optimal multi-stop delivery route on Google Maps"
                  >
                    <span>🗺️ Route ({{ filteredAdminOrdersWithCoords.length }} stops)</span>
                  </button>

                  <button @click="fetchAdminOrders" class="text-xs text-emerald-700 hover:underline font-bold flex items-center gap-1 cursor-pointer">
                    <span>🔄 Refresh</span>
                  </button>
                </div>
              </div>

              <!-- Row 2: Status Filter, Slot Filter & Search Bar -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                <div class="min-w-0">
                  <select 
                    v-model="adminFilterStatus" 
                    @change="fetchAdminOrders" 
                    class="w-full max-w-full px-2.5 py-2 text-xs font-bold bg-slate-50 border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 truncate"
                  >
                    <option value="all">All Statuses (Pending, Packed, Delivered...)</option>
                    <option value="Pending">Pending Orders Only (બાકી)</option>
                    <option value="Edited">✏️ Edited by Customer (સુધારેલ ઓર્ડર)</option>
                    <option value="Packed">Packed Orders Only</option>
                    <option value="Out for Delivery">Out for Delivery Only</option>
                    <option value="Delivered">Delivered Orders Only (સફળ ડિલિવરી)</option>
                    <option value="Cancelled">Cancelled Orders Only (રદ થયેલ)</option>
                  </select>
                </div>

                <div class="min-w-0">
                  <select 
                    v-model="adminSelectedSlotFilter" 
                    @change="fetchAdminOrders" 
                    class="w-full max-w-full px-2.5 py-2 text-xs font-bold bg-slate-50 border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 truncate"
                  >
                    <option value="all">All Delivery Slots</option>
                    <option v-for="s in storeSettings.delivery_slots" :key="s.name" :value="s.name">
                      {{ s.name }}
                    </option>
                  </select>
                </div>

                <div class="relative">
                  <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 text-xs">
                    🔍
                  </span>
                  <input 
                    v-model="adminOrderSearch" 
                    @input="debounceFetchOrders" 
                    type="text" 
                    placeholder="Search name, phone, order #, area..." 
                    class="w-full pl-7 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-medium"
                  />
                </div>
              </div>

              <!-- Row 3: KPI Metrics for the filtered range with Direct 1-Tap Filter Pills -->
              <div class="flex items-center justify-between text-xs font-bold bg-emerald-50/70 px-3 py-2 rounded-xl border border-emerald-100 text-emerald-900 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                  <span>Filtered Orders: <strong>{{ adminOrdersList.length }}</strong></span>
                  <span>•</span>
                  <span>Sales: <strong>₹{{ adminOrdersSummary.total_revenue || 0 }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5 text-[11px] flex-wrap">
                  <button 
                    @click="filterOrdersByStatus('all')" 
                    class="px-2 py-0.5 rounded-full font-bold cursor-pointer transition-all"
                    :class="adminFilterStatus === 'all' ? 'bg-slate-800 text-white shadow-xs' : 'bg-slate-200/80 text-slate-700 hover:bg-slate-300'"
                    title="Show all orders"
                  >
                    All: {{ adminOrdersSummary.total_orders || adminOrdersList.length }}
                  </button>
                  <button 
                    @click="filterOrdersByStatus('Pending')" 
                    class="px-2 py-0.5 rounded-full font-bold cursor-pointer transition-all"
                    :class="adminFilterStatus === 'Pending' ? 'bg-amber-600 text-white shadow-xs' : 'text-amber-800 bg-amber-100 hover:bg-amber-200'"
                    title="Filter to pending orders"
                  >
                    Pending: {{ adminOrdersSummary.pending_count || 0 }}
                  </button>
                  <button 
                    @click="filterOrdersByStatus('Edited')" 
                    class="px-2 py-0.5 rounded-full font-bold cursor-pointer transition-all flex items-center gap-1"
                    :class="adminFilterStatus === 'Edited' ? 'bg-blue-600 text-white shadow-xs' : 'text-blue-800 bg-blue-100 hover:bg-blue-200'"
                    title="Filter to orders edited by customer"
                  >
                    <span>✏️</span>
                    <span>Edited: {{ adminOrdersSummary.edited_count || adminEditedOrdersCount }}</span>
                  </button>
                  <button 
                    @click="filterOrdersByStatus('Cancelled')" 
                    class="px-2 py-0.5 rounded-full font-bold cursor-pointer transition-all"
                    :class="adminFilterStatus === 'Cancelled' ? 'bg-rose-600 text-white shadow-xs' : 'text-rose-800 bg-rose-100 hover:bg-rose-200'"
                    title="Filter to cancelled orders"
                  >
                    Cancelled: {{ adminOrdersSummary.cancelled_count || 0 }}
                  </button>
                  <button 
                    @click="filterOrdersByStatus('Delivered')" 
                    class="px-2 py-0.5 rounded-full font-bold cursor-pointer transition-all"
                    :class="adminFilterStatus === 'Delivered' ? 'bg-emerald-600 text-white shadow-xs' : 'text-emerald-800 bg-emerald-100 hover:bg-emerald-200'"
                    title="Filter to delivered orders"
                  >
                    Delivered: {{ adminOrdersSummary.delivered_count || 0 }}
                  </button>
                  <button 
                    v-if="adminFilterStartDate || adminFilterEndDate || adminFilterStatus !== 'all' || adminSelectedSlotFilter !== 'all' || adminOrderSearch" 
                    @click="resetOrderFilters" 
                    class="text-rose-600 underline font-bold hover:text-rose-800 ml-1 cursor-pointer"
                  >
                    Reset ✕
                  </button>
                </div>
              </div>
            </div>

            <!-- PRODUCT AGGREGATION SUMMARY: Total quantities per vegetable across filtered orders -->
            <div v-if="Object.keys(packingItemsSummary).length > 0" class="bg-white rounded-2xl border border-blue-200 shadow-2xs overflow-hidden">
              <button 
                @click="showPackingSummary = !showPackingSummary"
                class="w-full p-3 sm:p-3.5 flex items-center justify-between gap-2 cursor-pointer hover:bg-blue-50/50 transition-colors"
              >
                <div class="flex items-center gap-2">
                  <span class="text-base">📊</span>
                  <div class="text-left">
                    <span class="font-black text-sm text-slate-800 block">Products Aggregation Summary</span>
                    <span class="text-[11px] text-slate-500">Total quantity needed across {{ filteredAdminOrders.filter(o => o.status === 'Pending' || o.status === 'Packed').length }} pending/packed orders</span>
                  </div>
                </div>
                <div class="flex items-center gap-2">
                  <span class="bg-blue-100 text-blue-800 font-black text-xs px-2.5 py-0.5 rounded-lg border border-blue-200">
                    {{ Object.keys(packingItemsSummary).length }} items
                  </span>
                  <span class="text-slate-400 text-sm transition-transform" :class="showPackingSummary ? 'rotate-180' : ''">▼</span>
                </div>
              </button>

              <div v-if="showPackingSummary" class="border-t border-blue-100 p-3 sm:p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                  <div 
                    v-for="prod in productWiseAggregation" 
                    :key="prod.name"
                    class="bg-blue-50/50 p-3 rounded-2xl border border-blue-200/80 space-y-2 shadow-2xs"
                  >
                    <div class="flex items-center gap-2.5">
                      <img 
                        :src="prod.image || getFallbackImage(prod.name)" 
                        :alt="prod.name" 
                        class="w-12 h-12 object-cover rounded-xl border border-blue-200 bg-white shrink-0"
                      />
                      <div class="flex-1 min-w-0">
                        <span class="text-xs font-black text-slate-900 block truncate">{{ prod.name }}</span>
                        <span class="text-[11px] text-emerald-800 font-extrabold bg-emerald-100/80 px-2 py-0.5 rounded-md inline-block mt-0.5">
                          Total: {{ prod.totalEstimatedKg }} kg
                        </span>
                      </div>
                    </div>
                    <!-- Packets Breakdown (e.g. 500g x 3, 1kg x 2) -->
                    <div class="bg-white/90 p-2 rounded-xl border border-blue-100">
                      <span class="text-[10px] text-slate-500 font-bold block mb-1">Required Packets:</span>
                      <div class="flex flex-wrap gap-1.5">
                        <span 
                          v-for="(count, unit) in prod.packets" 
                          :key="unit"
                          class="bg-blue-100 text-blue-900 text-[10px] font-black px-2 py-0.5 rounded-lg border border-blue-300"
                        >
                          {{ count }} × {{ unit }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div v-if="filteredAdminOrders.length === 0" class="bg-white rounded-2xl p-8 text-center text-slate-400 border border-slate-200">
              <div class="text-4xl mb-2">📋</div>
              <p class="font-bold text-slate-600 text-sm">No orders matching this slot filter.</p>
            </div>

            <div v-else class="space-y-3">
              <div 
                v-for="order in filteredAdminOrders" 
                :key="order.id" 
                :class="[
                  order.status === 'Cancelled' 
                    ? 'border-2 border-rose-300 bg-rose-50/20 shadow-xs' 
                    : (order.is_edited ? 'border-2 border-amber-400 bg-amber-50/25 shadow-sm ring-1 ring-amber-300/70' : 'border border-slate-200 shadow-2xs'),
                  'bg-white rounded-2xl overflow-hidden transition-all'
                ]"
              >
                <!-- BANNER 1: CANCELLED ORDER HIGHLIGHT -->
                <div 
                  v-if="order.status === 'Cancelled'" 
                  class="bg-linear-to-r from-rose-100 via-rose-50 to-rose-100 border-b border-rose-200 px-3.5 py-2 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-rose-900 font-extrabold"
                >
                  <div class="flex items-center gap-1.5">
                    <span class="text-base">❌</span>
                    <span>CANCELLED BY {{ (order.cancelled_by || 'Customer').toUpperCase() }} • રદ થયેલ ઓર્ડર (પેક અથવા રવાના ન કરવો)</span>
                  </div>
                  <span v-if="order.cancelled_at" class="text-[11px] text-rose-700 font-medium">
                    Cancelled: {{ formatDate(order.cancelled_at) }}
                  </span>
                </div>

                <!-- BANNER 2: EDITED ORDER HIGHLIGHT WITH BEFORE/AFTER TOGGLE -->
                <div 
                  v-if="order.is_edited" 
                  class="bg-linear-to-r from-amber-100 via-amber-50 to-orange-100 border-b-2 border-amber-300 px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-amber-950 font-extrabold"
                >
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-base">✏️</span>
                    <span>ORDER MODIFIED BY {{ (order.edit_history && order.edit_history[order.edit_history.length - 1]?.edited_by) || 'Customer' }} (ઓર્ડરમાં સુધારો કરેલ છે)</span>
                    <span class="text-[10px] bg-amber-300/90 text-amber-950 px-2 py-0.5 rounded-md font-black uppercase tracking-wider">
                      Updated Items / Qty
                    </span>
                  </div>
                  <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                    <span v-if="order.edit_history && order.edit_history.length > 0" class="text-[11px] text-amber-800 font-medium hidden md:inline">
                      {{ order.edit_history.length }} edit(s)
                    </span>
                    <button 
                      type="button" 
                      @click="toggleOrderEditDiff(order.id)"
                      class="px-2.5 py-1 rounded-xl bg-white hover:bg-amber-50 text-amber-950 border border-amber-300 text-[11px] font-black cursor-pointer shadow-2xs transition-all flex items-center gap-1 active:scale-95"
                    >
                      <span>{{ expandedEditDiffs[order.id] ? 'Hide Comparison ▲' : '👁️ View What Changed (ફેરફાર જુઓ) ▼' }}</span>
                    </button>
                  </div>
                </div>

                <!-- BEFORE vs AFTER COMPARISON PANEL -->
                <div 
                  v-if="order.is_edited && expandedEditDiffs[order.id] && order.edit_history && order.edit_history.length > 0"
                  class="bg-linear-to-b from-amber-50/90 to-orange-50/50 p-3 sm:p-4 border-b-2 border-amber-300 space-y-3 animate-in fade-in slide-in-from-top-2 duration-150"
                >
                  <div class="flex items-center justify-between text-xs">
                    <div class="flex items-center gap-1.5 font-black text-amber-950">
                      <span>🔍</span>
                      <span>Before vs After Edit Comparison (ઓર્ડર સુધારાની વિગત):</span>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium">
                      Edited: {{ formatDate(order.edit_history[order.edit_history.length - 1].edited_at) }}
                    </span>
                  </div>

                  <!-- 2-Column Comparison Grid -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    
                    <!-- COLUMN 1: BEFORE EDIT -->
                    <div class="bg-white/95 p-3 rounded-2xl border border-rose-200/90 space-y-2 shadow-2xs">
                      <div class="flex items-center justify-between border-b border-rose-100 pb-1.5">
                        <span class="font-black text-rose-900 text-xs flex items-center gap-1">
                          <span>⏮️ Before Edit (પહેલા શું હતું):</span>
                        </span>
                        <span class="font-extrabold text-slate-700 text-xs">
                          Total: ₹{{ order.edit_history[order.edit_history.length - 1].previous_total_amount }}
                        </span>
                      </div>
                      
                      <!-- Previous Items List -->
                      <div class="space-y-1">
                        <div 
                          v-for="(pIt, pIdx) in getItemsArray(order.edit_history[order.edit_history.length - 1].previous_items)" 
                          :key="pIdx"
                          class="flex items-center justify-between text-[11px] bg-rose-50/50 px-2 py-1 rounded-lg text-slate-700"
                        >
                          <span class="font-semibold">{{ pIt.name }} ({{ pIt.unit || '1 unit' }})</span>
                          <span class="font-bold text-slate-800">x{{ pIt.qty }} = ₹{{ pIt.price * pIt.qty }}</span>
                        </div>
                      </div>

                      <div class="text-[10px] text-slate-500 pt-1 border-t border-slate-100 flex items-center justify-between">
                        <span>Slot: {{ order.edit_history[order.edit_history.length - 1].previous_slot }}</span>
                        <span>Items Subtotal: ₹{{ order.edit_history[order.edit_history.length - 1].previous_subtotal }}</span>
                      </div>
                    </div>

                    <!-- COLUMN 2: AFTER EDIT (CURRENT DISPATCH) -->
                    <div class="bg-white/95 p-3 rounded-2xl border-2 border-emerald-400 space-y-2 shadow-2xs">
                      <div class="flex items-center justify-between border-b border-emerald-100 pb-1.5">
                        <span class="font-black text-emerald-900 text-xs flex items-center gap-1">
                          <span>⏭️ After Edit / Current (હવે નવો સુધારેલ ઓર્ડર):</span>
                        </span>
                        <span class="font-black text-emerald-800 text-xs">
                          Total: ₹{{ order.edit_history[order.edit_history.length - 1].new_total_amount }}
                        </span>
                      </div>

                      <!-- Current Items List with Green Highlight -->
                      <div class="space-y-1">
                        <div 
                          v-for="(nIt, nIdx) in getItemsArray(order.edit_history[order.edit_history.length - 1].new_items)" 
                          :key="nIdx"
                          class="flex items-center justify-between text-[11px] bg-emerald-50/80 px-2 py-1 rounded-lg border border-emerald-200 text-emerald-950 font-bold"
                        >
                          <span class="flex items-center gap-1">
                            <span>✅</span>
                            <span>{{ nIt.name }} ({{ nIt.unit || '1 unit' }})</span>
                          </span>
                          <span class="font-black text-emerald-800">x{{ nIt.qty }} = ₹{{ nIt.price * nIt.qty }}</span>
                        </div>
                      </div>

                      <div class="text-[10px] text-slate-500 pt-1 border-t border-slate-100 flex items-center justify-between">
                        <span>Slot: {{ order.edit_history[order.edit_history.length - 1].new_slot }}</span>
                        <span>Items Subtotal: ₹{{ order.edit_history[order.edit_history.length - 1].new_subtotal }}</span>
                      </div>
                    </div>

                  </div>

                  <!-- Net Difference Strip -->
                  <div class="flex items-center justify-between bg-white px-3 py-2 rounded-xl border border-amber-200 text-xs">
                    <span class="font-bold text-slate-700">Net Amount Difference (કુલ રકમમાં ફેરફાર):</span>
                    <span 
                      class="font-black px-2.5 py-0.5 rounded-full text-xs"
                      :class="order.edit_history[order.edit_history.length - 1].new_total_amount >= order.edit_history[order.edit_history.length - 1].previous_total_amount ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200'"
                    >
                      {{ order.edit_history[order.edit_history.length - 1].new_total_amount >= order.edit_history[order.edit_history.length - 1].previous_total_amount ? '+' : '' }}₹{{ order.edit_history[order.edit_history.length - 1].new_total_amount - order.edit_history[order.edit_history.length - 1].previous_total_amount }}
                    </span>
                  </div>
                </div>

                <!-- Order Header (Click to Open/Close Details - Closed by Default) -->
                <div 
                  @click="toggleAdminOrderDetails(order.id)"
                  class="p-3.5 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 cursor-pointer select-none hover:bg-slate-100/70 transition-colors"
                  :class="isAdminOrderExpanded(order.id) ? 'border-b border-slate-100' : ''"
                >
                  <div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <span class="font-extrabold text-sm sm:text-base text-slate-800">#{{ order.order_code }}</span>
                      <span class="text-[10px] bg-emerald-50 text-emerald-800 border border-emerald-200 px-1.5 py-0.5 rounded font-extrabold">
                        {{ order.slot }}
                      </span>
                      <span :class="getOrderStatusClass(order.status)" class="text-[10px] font-black px-2 py-0.5 rounded-lg uppercase tracking-wider">
                        {{ order.status }}
                      </span>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap text-[11px] text-slate-600 font-semibold mt-1">
                      <span>👤 {{ order.customer_name }}</span>
                      <span>•</span>
                      <span>📞 {{ order.phone }}</span>
                      <span>•</span>
                      <span>🧺 {{ getItemsArray(order.items).length }} items</span>
                      <span class="text-slate-400 font-normal">• {{ formatDate(order.created_at) }}</span>
                    </div>
                  </div>

                  <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0" @click.stop>
                    <div class="text-left sm:text-right">
                      <span class="font-black text-base sm:text-lg text-emerald-800 block leading-tight">₹{{ order.total_amount }}</span>
                      <span class="inline-block mt-0.5 text-[9px] bg-emerald-100 text-emerald-800 font-extrabold px-1.5 py-0.2 rounded">
                        {{ order.payment_method }}
                      </span>
                    </div>
                    <button 
                      type="button"
                      @click="toggleAdminOrderDetails(order.id)"
                      class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-2xs cursor-pointer transition-all"
                    >
                      {{ isAdminOrderExpanded(order.id) ? 'Hide Details ▲' : 'View Details ▾' }}
                    </button>
                  </div>
                </div>

                <div v-if="isAdminOrderExpanded(order.id)" class="p-3.5 space-y-3 bfm-accordion-enter-active">
                  <!-- Customer Details & Distance from Gundavadi -->
                  <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                      <span class="font-bold text-slate-800">👤 {{ order.customer_name }}</span>
                      <a :href="'tel:' + order.phone" class="text-emerald-700 font-bold flex items-center gap-1">
                        📞 {{ order.phone }}
                      </a>
                    </div>
                    <p class="text-slate-600 text-[11px] leading-tight">📍 {{ order.address }}</p>

                    <div class="flex items-center justify-between pt-1 text-[11px]">
                      <span v-if="order.latitude && order.longitude" class="text-emerald-800 font-bold flex items-center gap-1">
                        <span>🎯 {{ getDistanceFromHub(order.latitude, order.longitude) }} km from Gundavadi</span>
                      </span>
                      <span v-else class="text-slate-400">GPS not pinned</span>

                      <div v-if="order.latitude && order.longitude" class="flex items-center gap-1.5">
                        <a 
                          :href="'https://www.google.com/maps/dir/?api=1&origin=' + (storeSettings.hub_latitude || '22.2925') + ',' + (storeSettings.hub_longitude || '70.8035') + '&destination=' + order.latitude + ',' + order.longitude + '&travelmode=two-wheeler'" 
                          target="_blank" 
                          class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-2 py-0.5 rounded-md inline-flex items-center gap-1 shadow-2xs"
                        >
                          🛵 Route from Hub
                        </a>
                        <a 
                          :href="'https://www.google.com/maps?q=' + order.latitude + ',' + order.longitude" 
                          target="_blank" 
                          class="text-blue-600 hover:underline font-bold text-[10px]"
                        >
                          Map
                        </a>
                      </div>
                    </div>
                  </div>

                  <!-- Items Grid with Images -->
                  <div>
                    <span class="text-[11px] text-slate-400 font-bold block mb-1.5">🧺 Items in this order:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                      <div 
                        v-for="item in getOrderItems(order)" 
                        :key="item.id" 
                        class="flex items-center gap-2 bg-slate-50/60 p-2 rounded-xl border border-slate-100"
                      >
                        <img 
                          :src="item.image || getFallbackImage(item.name)" 
                          :alt="item.name" 
                          class="w-9 h-9 object-cover rounded-lg border border-slate-200 shrink-0"
                        />
                        <div class="flex-1 min-w-0">
                          <span class="text-[11px] font-bold text-slate-800 block truncate">{{ item.name }}</span>
                          <span class="text-[10px] text-slate-500">{{ item.unit || '1 unit' }} • ₹{{ item.price }}</span>
                        </div>
                        <div class="text-right shrink-0">
                          <span class="text-xs font-black text-emerald-700 block">x{{ item.qty }}</span>
                          <span class="text-[10px] text-slate-600 font-bold">₹{{ item.price * item.qty }}</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Financial Summary Row -->
                  <div class="bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-100 flex items-center justify-between gap-3 text-xs flex-wrap">
                    <div class="flex items-center gap-3">
                      <div>
                        <span class="text-[10px] text-slate-500 block">Subtotal</span>
                        <span class="font-bold text-slate-800">₹{{ order.subtotal }}</span>
                      </div>
                      <div class="border-l border-emerald-200 pl-3">
                        <span class="text-[10px] text-slate-500 block">Delivery</span>
                        <span class="font-bold" :class="Number(order.delivery_fee) === 0 ? 'text-emerald-700' : 'text-slate-800'">
                          {{ Number(order.delivery_fee) === 0 ? 'FREE' : '₹' + order.delivery_fee }}
                        </span>
                      </div>
                    </div>
                    <div class="text-right">
                      <span class="text-[10px] text-slate-500 block">Grand Total</span>
                      <span class="font-black text-emerald-800 text-sm">₹{{ order.total_amount }}</span>
                    </div>
                  </div>

                  <!-- Status & Actions -->
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5">
                      <span class="text-[11px] text-slate-500 font-bold">Status:</span>
                      <select 
                        :value="order.status" 
                        @change="updateOrderStatus(order.id, $event.target.value)"
                        :class="getOrderStatusClass(order.status)"
                        class="text-xs font-bold px-2 py-1 rounded-lg border border-transparent outline-hidden cursor-pointer"
                      >
                        <option value="Pending">⏳ Pending</option>
                        <option value="Packed">📦 Packed</option>
                        <option value="Out for Delivery">🛵 Out for Delivery</option>
                        <option value="Delivered">✅ Delivered</option>
                        <option value="Cancelled">❌ Cancelled</option>
                      </select>
                    </div>

                    <a 
                      :href="'tel:' + order.phone" 
                      class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-2xs inline-flex items-center justify-center gap-1"
                    >
                      <span>📞 Call Customer</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 2: CATEGORY MANAGEMENT (ACTIVE / INACTIVE TOGGLE) -->
          <div v-if="adminTab === 'categories'" class="space-y-4">
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-2xs">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                <div>
                  <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Categories Management</h3>
                  <p class="text-[11px] sm:text-xs text-slate-500">
                    Turn off any category below to immediately remove it and all its products from the customer website.
                  </p>
                </div>
                <button 
                  @click="openAddCategoryModal" 
                  class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-xl cursor-pointer self-start sm:self-auto flex items-center gap-1"
                >
                  <span>+ New Category</span>
                </button>
              </div>

              <!-- Categories List (Responsive Cards) -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2">
                <div 
                  v-for="cat in adminCategoriesList" 
                  :key="cat.id" 
                  class="p-3.5 sm:p-4 rounded-2xl border transition-all"
                  :class="cat.is_active ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-300 bg-slate-50 opacity-75'"
                >
                  <div class="flex items-center justify-between gap-2 mb-2">
                    <div class="flex items-center gap-2.5">
                      <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-2xl shadow-2xs shrink-0 overflow-hidden">
                        <img v-if="cat.image" :src="cat.image" :alt="cat.name" class="w-full h-full object-cover" />
                        <span v-else>{{ cat.icon || '📁' }}</span>
                      </div>
                      <div>
                        <h4 class="font-extrabold text-sm text-slate-900">{{ cat.name }}</h4>
                        <span class="text-[10px] font-mono text-slate-500">slug: {{ cat.slug }}</span>
                      </div>
                    </div>

                    <!-- ACTIVE / INACTIVE TOGGLE SWITCH -->
                    <div class="flex flex-col items-end gap-1">
                      <button 
                        @click="toggleCategoryActive(cat)"
                        :class="cat.is_active ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700'"
                        class="px-2.5 py-1 rounded-full text-xs font-black shadow-2xs transition-all cursor-pointer flex items-center gap-1"
                      >
                        <span class="w-2 h-2 rounded-full" :class="cat.is_active ? 'bg-emerald-200 animate-pulse' : 'bg-slate-500'"></span>
                        <span>{{ cat.is_active ? 'Active (ON)' : 'Inactive (OFF)' }}</span>
                      </button>
                    </div>
                  </div>

                  <div class="flex items-center justify-between pt-2 border-t border-slate-200/70 text-xs">
                    <span class="text-slate-500 font-semibold text-[11px]">
                      {{ cat.products_count || 0 }} Products Linked
                    </span>

                    <div class="flex items-center gap-1.5">
                      <button 
                        @click="openEditCategoryModal(cat)"
                        class="text-emerald-700 hover:text-emerald-800 bg-white hover:bg-emerald-50 border border-slate-200 px-2.5 py-1 rounded-lg text-xs font-bold cursor-pointer"
                      >
                        ✏️ Edit
                      </button>
                      <button 
                        @click="deleteCategory(cat.id)" 
                        class="text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 px-2 py-1 rounded-lg text-xs font-bold cursor-pointer"
                        title="Delete Category"
                      >
                        ✕
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 3: PRODUCTS & MULTI-WEIGHT PRICING (500g, 1kg) -->
          <div v-if="adminTab === 'products'" class="space-y-4">
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-2xs">
              
              <!-- Filter by Category Bar -->
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 mb-4">
                <div>
                  <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Products & Weight Management</h3>
                  <p class="text-[11px] text-slate-500">Configure prices, 500g / 1kg weight tiers, and stock status</p>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                  <label class="text-xs font-bold text-slate-600 shrink-0">Filter:</label>
                  <select 
                    v-model="adminSelectedCategoryFilter" 
                    class="w-full sm:w-auto max-w-full px-2.5 py-1.5 text-xs font-bold bg-slate-50 border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 truncate"
                  >
                    <option value="all">All Categories ({{ adminProductsList.length }})</option>
                    <option v-for="cat in adminCategoriesList" :key="cat.slug" :value="cat.slug">
                      {{ cat.name }}
                    </option>
                  </select>
                </div>
              </div>

              <!-- Product Cards List (Responsive Mobile View) -->
              <div class="space-y-3">
                <div 
                  v-for="item in filteredAdminProducts" 
                  :key="item.id" 
                  class="p-3 sm:p-4 rounded-2xl border border-slate-200 bg-white shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3 hover:border-emerald-300 transition-colors"
                >
                  <!-- Left: Image & Name -->
                  <div class="flex items-center gap-3 min-w-0">
                    <img 
                      :src="item.image || getFallbackImage(item.name)" 
                      :alt="item.name"
                      class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover shrink-0 border border-slate-200 bg-slate-50"
                      loading="lazy"
                    />
                    <div class="min-w-0">
                      <div class="flex items-center gap-2">
                        <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 truncate">{{ item.name }}</h4>
                        <span v-if="item.is_fresh_today" class="text-[9px] font-bold text-emerald-800 bg-emerald-100 px-1.5 py-0.2 rounded shrink-0">
                          Fresh Today
                        </span>
                      </div>
                      <p class="text-[10px] sm:text-xs text-slate-500 mt-0.5">
                        Category: <strong class="text-slate-700">{{ item.category_name || item.category_id }}</strong>
                      </p>
                      <p class="text-[11px] text-emerald-700 font-bold mt-0.5">
                        Base: ₹{{ item.price }} / {{ item.unit }}
                      </p>
                    </div>
                  </div>

                  <!-- Middle: Unit Options (e.g. 500g, 1kg) -->
                  <div class="bg-slate-50 p-2 sm:p-2.5 rounded-xl border border-slate-100 flex-1 max-w-sm">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">
                      Configured Weight Tiers:
                    </span>
                    <div class="flex flex-wrap gap-1.5">
                      <div 
                        v-for="(opt, idx) in (item.unit_options || [{ unit: item.unit, price: item.price }])" 
                        :key="idx" 
                        class="bg-white border border-slate-200 px-2 py-0.5 rounded-lg text-xs font-bold text-slate-800 flex items-center gap-1 shadow-2xs"
                      >
                        <span class="text-slate-600">{{ opt.unit }}:</span>
                        <span class="text-emerald-700">₹{{ opt.price }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- Right: Actions -->
                  <div class="flex items-center justify-between sm:justify-end gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                    <button 
                      @click="toggleProductStock(item)" 
                      :class="item.in_stock ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-rose-100 text-rose-800 border-rose-300'"
                      class="px-2.5 py-1 rounded-xl text-xs font-bold border cursor-pointer"
                    >
                      {{ item.in_stock ? 'In Stock ✓' : 'Out of Stock ✕' }}
                    </button>

                    <button 
                      @click="openEditProductModal(item)" 
                      class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded-xl text-xs font-bold border border-slate-300 cursor-pointer flex items-center gap-1"
                    >
                      <span>✏️ Edit</span>
                    </button>

                    <button 
                      @click="deleteProduct(item.id)" 
                      class="text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 p-1.5 rounded-xl cursor-pointer"
                      title="Delete Product"
                    >
                      🗑️
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 4: REGISTERED CUSTOMERS DIRECTORY & ORDER HISTORY -->
          <div v-if="adminTab === 'customers'" class="space-y-4">
            <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-2xs space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                  <h3 class="font-extrabold text-sm sm:text-base text-slate-800 flex items-center gap-1.5">
                    <span>👥</span>
                    <span>Registered Customers Directory (નોંધાયેલા ગ્રાહકો)</span>
                  </h3>
                  <p class="text-[11px] sm:text-xs text-slate-500">
                    Track all registered customers, lifetime orders count, total spent, and past delivery receipts.
                  </p>
                </div>

                <div class="flex items-center gap-2">
                  <button 
                    @click="fetchAdminCustomers" 
                    class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs px-3 py-1.5 rounded-xl border border-emerald-200 cursor-pointer flex items-center gap-1"
                  >
                    <span>🔄 Refresh</span>
                  </button>
                </div>
              </div>

              <!-- Customer Metrics Row -->
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 bg-slate-50 p-3 rounded-2xl border border-slate-200 text-xs">
                <div>
                  <span class="text-slate-500 text-[10px] block font-semibold">Total Registered:</span>
                  <span class="text-base font-black text-slate-800">{{ adminCustomersSummary.total_customers || adminCustomersList.length }}</span>
                </div>
                <div>
                  <span class="text-slate-500 text-[10px] block font-semibold">With Orders:</span>
                  <span class="text-base font-black text-emerald-700">{{ adminCustomersSummary.customers_with_orders || 0 }}</span>
                </div>
                <div>
                  <span class="text-slate-500 text-[10px] block font-semibold">Repeat Buyers (2+):</span>
                  <span class="text-base font-black text-blue-700">{{ adminCustomersSummary.repeat_customers || 0 }}</span>
                </div>
                <div>
                  <span class="text-slate-500 text-[10px] block font-semibold">Total Revenue:</span>
                  <span class="text-base font-black text-emerald-800">₹{{ adminCustomersSummary.total_revenue || 0 }}</span>
                </div>
              </div>

              <!-- Search Bar -->
              <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                  🔍
                </span>
                <input 
                  v-model="adminCustomerSearch" 
                  @input="debounceFetchCustomers" 
                  type="text" 
                  placeholder="Search customer by name, mobile number, or street address..." 
                  class="w-full pl-8 pr-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-medium"
                />
              </div>

              <!-- Customers List / Cards -->
              <div v-if="adminCustomersList.length === 0" class="py-12 text-center text-slate-400 space-y-2">
                <div class="text-4xl">👥</div>
                <p class="text-xs font-bold text-slate-600">No registered customers found matching your search.</p>
              </div>

              <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div 
                  v-for="cust in adminCustomersList" 
                  :key="cust.id" 
                  class="bg-white rounded-2xl border border-slate-200 hover:border-emerald-300 shadow-2xs hover:shadow-md transition-all p-4 space-y-3 flex flex-col justify-between"
                >
                  <!-- Customer Header -->
                  <div>
                    <div class="flex items-start justify-between gap-2">
                      <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-base font-black shrink-0 shadow-2xs">
                          {{ cust.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                          <div class="flex items-center gap-1.5 flex-wrap">
                            <h4 class="font-black text-sm text-slate-900 leading-tight">{{ cust.name }}</h4>
                            <span class="text-[9px] bg-slate-100 text-slate-600 font-bold px-1.5 py-0.2 rounded font-mono">
                              #CUST-{{ cust.id }}
                            </span>
                          </div>
                          <a :href="'tel:' + cust.phone" class="text-emerald-700 hover:underline font-bold text-xs inline-flex items-center gap-1 mt-0.5">
                            📞 +91 {{ cust.phone }}
                          </a>
                        </div>
                      </div>

                      <div class="text-right shrink-0">
                        <span class="text-[10px] text-slate-400 block font-medium">Joined: {{ formatDate(cust.created_at) }}</span>
                        <span 
                          :class="cust.orders_count > 0 ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'"
                          class="text-[10px] font-black px-2 py-0.5 rounded-lg border inline-block mt-1"
                        >
                          {{ cust.orders_count }} Orders Placed
                        </span>
                      </div>
                    </div>

                    <!-- Address & Distance -->
                    <div class="mt-2.5 text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-100 space-y-1">
                      <div class="flex items-start gap-1">
                        <span class="text-slate-400 shrink-0">📍</span>
                        <p class="text-[11px] text-slate-700 font-medium leading-relaxed">
                          {{ cust.address || 'Doorstep address not recorded yet' }}
                        </p>
                      </div>
                      <div v-if="cust.latitude && cust.longitude" class="text-[10px] text-emerald-800 font-bold flex items-center gap-1 pl-4">
                        <span>🎯 {{ getDistanceFromHub(cust.latitude, cust.longitude) }} km from Gundavadi Hub</span>
                      </div>
                    </div>
                  </div>

                  <!-- Footer / Order History Button -->
                  <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="text-xs">
                      <span class="text-[10px] text-slate-400 block">Total Lifetime Spent:</span>
                      <span class="font-black text-emerald-800 text-sm">₹{{ cust.total_spent || 0 }}</span>
                    </div>

                    <button 
                      @click="viewCustomerOrders(cust)" 
                      :disabled="!cust.recent_orders || cust.recent_orders.length === 0"
                      :class="cust.recent_orders && cust.recent_orders.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer active:scale-95' : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                      class="px-3 py-1.5 rounded-xl text-xs font-bold shadow-2xs transition-all flex items-center gap-1"
                    >
                      <span>📜 View Orders ({{ cust.recent_orders ? cust.recent_orders.length : 0 }})</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 5: DYNAMIC DELIVERY TIME SLOTS & PER-KM DISTANCE CHARGING -->
          <div v-if="adminTab === 'settings'" class="max-w-2xl mx-auto space-y-5">
            
            <!-- SECTION 0: STORE OPERATING STATUS & ADVANCE HOLIDAY (દુકાન ચાલુ / રજા & એડવાન્સ હોલિડે) -->
            <div 
              class="bg-white rounded-3xl p-5 sm:p-7 border-2 shadow-2xs space-y-4"
              :class="settingsForm.is_store_closed ? 'border-amber-400 bg-amber-50/20' : 'border-emerald-300'"
            >
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-base font-extrabold text-slate-800">Store Operating Status (દુકાન ચાલુ / રજા)</h3>
                    <span 
                      v-if="!settingsForm.is_store_closed"
                      class="text-[10px] font-black px-2.5 py-0.5 rounded-full border border-emerald-300 bg-emerald-100 text-emerald-800 uppercase tracking-wider"
                    >
                      ✅ Open for Orders (સામાન્ય રીતે ચાલુ)
                    </span>
                    <span 
                      v-else-if="settingsForm.store_closure_type === 'tomorrow_only'"
                      class="text-[10px] font-black px-2.5 py-0.5 rounded-full border border-amber-300 bg-amber-100 text-amber-900 uppercase tracking-wider"
                    >
                      📅 Tomorrow Closed (આવતીકાલે રજા - આજે ચાલુ)
                    </span>
                    <span 
                      v-else-if="settingsForm.store_closure_type === 'holiday_advance'"
                      class="text-[10px] font-black px-2.5 py-0.5 rounded-full border border-rose-300 bg-rose-100 text-rose-800 uppercase tracking-wider"
                    >
                      🏖️ Holiday / Next 2+ Days Closed (આવતા દિવસોમાં રજા)
                    </span>
                    <span 
                      v-else-if="settingsForm.store_closure_type === 'custom_range'"
                      class="text-[10px] font-black px-2.5 py-0.5 rounded-full border border-purple-300 bg-purple-100 text-purple-900 uppercase tracking-wider"
                    >
                      📅 Date Range Closed (તારીખ મુજબ રજા)
                    </span>
                    <span 
                      v-else
                      class="text-[10px] font-black px-2.5 py-0.5 rounded-full border border-rose-300 bg-rose-100 text-rose-800 uppercase tracking-wider"
                    >
                      🛑 Immediate Pause (હમણાં બંધ)
                    </span>
                  </div>
                  <p class="text-xs text-slate-500 mt-1">
                    Control store open hours, market holidays, custom date ranges, or advance closure (e.g. tomorrow closed or custom date range).
                  </p>
                </div>

                <!-- Reopen Store Quick Button (if closed) -->
                <button 
                  v-if="settingsForm.is_store_closed"
                  type="button" 
                  @click="settingsForm.is_store_closed = false; settingsForm.store_closure_type = 'immediate'"
                  class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-black shadow-xs cursor-pointer shrink-0 transition-all flex items-center justify-center gap-1.5 self-start sm:self-auto"
                >
                  <span>✓ Reopen Store (દુકાન ચાલુ કરો)</span>
                </button>
              </div>

              <!-- 5 Clean Operating Mode Options -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 pt-1">
                <!-- Option 1: Open Normally -->
                <button 
                  type="button"
                  @click="settingsForm.is_store_closed = false"
                  :class="!settingsForm.is_store_closed ? 'border-emerald-500 bg-emerald-50 text-emerald-900 ring-2 ring-emerald-400 font-extrabold' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold'"
                  class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex flex-col justify-between"
                >
                  <div class="flex items-center justify-between mb-1">
                    <span class="text-base">🟢</span>
                    <span v-if="!settingsForm.is_store_closed" class="text-[9px] bg-emerald-600 text-white px-1.5 py-0.5 rounded-full font-black">ACTIVE</span>
                  </div>
                  <div class="text-xs font-bold leading-tight">Open as Usual</div>
                  <div class="text-[10px] text-slate-500 mt-0.5">Today & tomorrow delivery slots open</div>
                </button>

                <!-- Option 2: Tomorrow Closed Only -->
                <button 
                  type="button"
                  @click="settingsForm.is_store_closed = true; settingsForm.store_closure_type = 'tomorrow_only'; if (!settingsForm.store_closed_reason || settingsForm.store_closed_reason.includes('માર્કેટ')) settingsForm.store_closed_reason = 'Tomorrow Market Holiday (આવતીકાલે માર્કેટ રજા હોવાથી બંધ રહેશે)'; settingsForm.allow_advance_orders = true;"
                  :class="settingsForm.is_store_closed && settingsForm.store_closure_type === 'tomorrow_only' ? 'border-amber-500 bg-amber-50 text-amber-950 ring-2 ring-amber-400 font-extrabold' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold'"
                  class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex flex-col justify-between"
                >
                  <div class="flex items-center justify-between mb-1">
                    <span class="text-base">📅</span>
                    <span v-if="settingsForm.is_store_closed && settingsForm.store_closure_type === 'tomorrow_only'" class="text-[9px] bg-amber-600 text-white px-1.5 py-0.5 rounded-full font-black">ACTIVE</span>
                  </div>
                  <div class="text-xs font-bold leading-tight">Tomorrow Closed</div>
                  <div class="text-[10px] text-slate-500 mt-0.5">Open today, skips tomorrow, books next day</div>
                </button>

                <!-- Option 3: Next 2+ Days Holiday -->
                <button 
                  type="button"
                  @click="settingsForm.is_store_closed = true; settingsForm.store_closure_type = 'holiday_advance'; if (!settingsForm.store_closed_reason || settingsForm.store_closed_reason.includes('Tomorrow')) settingsForm.store_closed_reason = 'Market Holiday (માર્કેટ રજા હોવાથી આગામી દિવસોમાં બંધ રહેશે)'; settingsForm.allow_advance_orders = true;"
                  :class="settingsForm.is_store_closed && settingsForm.store_closure_type === 'holiday_advance' ? 'border-rose-500 bg-rose-50 text-rose-950 ring-2 ring-rose-400 font-extrabold' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold'"
                  class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex flex-col justify-between"
                >
                  <div class="flex items-center justify-between mb-1">
                    <span class="text-base">🏖️</span>
                    <span v-if="settingsForm.is_store_closed && settingsForm.store_closure_type === 'holiday_advance'" class="text-[9px] bg-rose-600 text-white px-1.5 py-0.5 rounded-full font-black">ACTIVE</span>
                  </div>
                  <div class="text-xs font-bold leading-tight">Next 2+ Days Holiday</div>
                  <div class="text-[10px] text-slate-500 mt-0.5">Closed until date / accept advance orders</div>
                </button>

                <!-- Option 4: Custom Date Range (તારીખ મુજબ રજા) -->
                <button 
                  type="button"
                  @click="settingsForm.is_store_closed = true; settingsForm.store_closure_type = 'custom_range'; if (!settingsForm.store_closed_reason) settingsForm.store_closed_reason = 'Closed for Holiday (રજા હોવાથી સ્ટોર બંધ છે)'; settingsForm.allow_advance_orders = true;"
                  :class="settingsForm.is_store_closed && settingsForm.store_closure_type === 'custom_range' ? 'border-purple-600 bg-purple-50 text-purple-950 ring-2 ring-purple-400 font-extrabold' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold'"
                  class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex flex-col justify-between"
                >
                  <div class="flex items-center justify-between mb-1">
                    <span class="text-base">📆</span>
                    <span v-if="settingsForm.is_store_closed && settingsForm.store_closure_type === 'custom_range'" class="text-[9px] bg-purple-600 text-white px-1.5 py-0.5 rounded-full font-black">ACTIVE</span>
                  </div>
                  <div class="text-xs font-bold leading-tight">Custom Date Range</div>
                  <div class="text-[10px] text-slate-500 mt-0.5">તારીખ મુજબ રજા (From Date - To Date)</div>
                </button>

                <!-- Option 5: Immediate Pause -->
                <button 
                  type="button"
                  @click="settingsForm.is_store_closed = true; settingsForm.store_closure_type = 'immediate'; settingsForm.allow_advance_orders = false;"
                  :class="settingsForm.is_store_closed && settingsForm.store_closure_type === 'immediate' ? 'border-red-600 bg-red-50 text-red-950 ring-2 ring-red-400 font-extrabold' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold'"
                  class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex flex-col justify-between"
                >
                  <div class="flex items-center justify-between mb-1">
                    <span class="text-base">🛑</span>
                    <span v-if="settingsForm.is_store_closed && settingsForm.store_closure_type === 'immediate'" class="text-[9px] bg-red-600 text-white px-1.5 py-0.5 rounded-full font-black">ACTIVE</span>
                  </div>
                  <div class="text-xs font-bold leading-tight">Immediate Pause</div>
                  <div class="text-[10px] text-slate-500 mt-0.5">Pause all checkouts immediately</div>
                </button>
              </div>

              <!-- Holiday Reason & Reopening Inputs (Shown whenever any closure mode is chosen) -->
              <div v-if="settingsForm.is_store_closed" class="pt-3 pb-2 px-4 bg-white rounded-2xl border border-slate-200 space-y-3">
                
                <!-- Custom Date Range Pickers (Shown when custom_range is selected) -->
                <div v-if="settingsForm.store_closure_type === 'custom_range'" class="bg-purple-50/70 border border-purple-200 rounded-2xl p-3 space-y-2">
                  <div class="flex items-center gap-2 text-purple-900 font-extrabold text-xs">
                    <span>📅</span>
                    <span>Set Specific Closure Date Range (કઈ તારીખથી કઈ તારીખ સુધી રજા રાખવી છે?):</span>
                  </div>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-[11px] font-bold text-slate-700 mb-1">
                        Closure Start Date (રજા શરૂ તારીખ) *
                      </label>
                      <input 
                        v-model="settingsForm.closure_start_date" 
                        type="date" 
                        class="w-full px-3 py-2 text-xs bg-white border border-purple-300 rounded-xl outline-hidden font-bold text-slate-800 focus:border-purple-600 cursor-pointer"
                      />
                    </div>
                    <div>
                      <label class="block text-[11px] font-bold text-slate-700 mb-1">
                        Closure End Date (રજા સમાપ્ત તારીખ) *
                      </label>
                      <input 
                        v-model="settingsForm.closure_end_date" 
                        type="date" 
                        class="w-full px-3 py-2 text-xs bg-white border border-purple-300 rounded-xl outline-hidden font-bold text-slate-800 focus:border-purple-600 cursor-pointer"
                      />
                    </div>
                  </div>
                  <p class="text-[10px] text-purple-700 font-medium">
                    Delivery slots on dates between <strong>{{ settingsForm.closure_start_date || 'Start Date' }}</strong> and <strong>{{ settingsForm.closure_end_date || 'End Date' }}</strong> will be blocked automatically on customer checkout.
                  </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">
                      Closed Reason (ગ્રાહકને વેબસાઈટ પર દેખાશે) *
                    </label>
                    <input 
                      v-model="settingsForm.store_closed_reason" 
                      type="text" 
                      placeholder="e.g. Market Holiday / આવતીકાલે માર્કેટ રજા હોવાથી બંધ રહેશે" 
                      class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl outline-hidden font-bold text-slate-800 focus:bg-white focus:border-emerald-500"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">
                      Reopening Date / Next Slot (ક્યારે ફરી ખુલશે?) *
                    </label>
                    <input 
                      v-model="settingsForm.store_reopen_date" 
                      type="text" 
                      placeholder="e.g. Day After Tomorrow (7:30 AM) / 30 Nov / Monday" 
                      class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl outline-hidden font-bold text-slate-800 focus:bg-white focus:border-emerald-500"
                    />
                  </div>
                </div>

                <!-- Advance Booking Option for Holiday / Next 2 days / Custom Range -->
                <div v-if="settingsForm.store_closure_type !== 'immediate'" class="pt-2 border-t border-slate-100 flex items-center justify-between">
                  <div>
                    <span class="text-xs font-bold text-slate-800 block">Accept Advance Orders for Reopening Day? (ખુલ્યા પછીના દિવસ માટે એડવાન્સ ઓર્ડર લેવા?)</span>
                    <span class="text-[11px] text-slate-500">Customers can order now, and items will be packed & delivered on the reopening date.</span>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" v-model="settingsForm.allow_advance_orders" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                  </label>
                </div>
              </div>
            </div>

            <!-- SECTION A: DYNAMIC DELIVERY TIME SLOTS & CUTOFF TIMINGS -->
            <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200 shadow-2xs space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-base font-extrabold text-slate-800">Delivery Time Slots & Cutoff Timings (ડિલિવરી સ્લોટ અને કટઓફ સમય)</h3>
                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded-full text-[11px] font-semibold">🕒 IST (Asia/Kolkata)</span>
                  </div>
                  <p class="text-xs text-slate-500 mt-0.5">Control daily slots, morning/evening cutoff hours, and automatic order edit/cancel lockout rules based on Indian Standard Time.</p>
                </div>
                <button 
                  @click="addNewDeliverySlot" 
                  class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-xl cursor-pointer self-start sm:self-auto flex items-center gap-1 shadow-2xs"
                >
                  <span>+</span>
                  <span>Add New Slot</span>
                </button>
              </div>

              <!-- Clear Visual Guide: Setting Morning Slot & Customer Edit Rules -->
              <div class="bg-blue-50/80 border border-blue-200 rounded-2xl p-3.5 sm:p-4 text-xs space-y-2.5">
                <div class="flex items-center gap-2 text-blue-900 font-extrabold text-xs sm:text-sm">
                  <span>💡</span>
                  <span>How Slot Cutoffs & Customer Order Edit/Cancel Work (સ્લોટ કટઓફ અને ગ્રાહક ફેરફાર નિયમો)</span>
                </div>
                <p class="text-blue-800 leading-relaxed text-[11px] sm:text-xs">
                  Each delivery slot has its own individual <strong>Cutoff Closing Time</strong>. Customers can place, edit items/quantities, or cancel orders in <em>My Orders</em> <strong>ONLY BEFORE</strong> this closing time:
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                  <div class="bg-white/95 p-3 rounded-xl border border-blue-100 space-y-1 shadow-2xs">
                    <span class="font-black text-slate-800 flex items-center gap-1.5">
                      <span>🌅</span> Morning Slot Closing (સવારનો કટઓફ સમય):
                    </span>
                    <p class="text-slate-600 leading-normal">
                      Set cutoff to e.g. <strong class="text-emerald-700 bg-emerald-50 px-1 py-0.2 rounded font-black">07:00 (7:00 AM)</strong>. Morning slot orders & customer self-edit/cancel options lock at 7:00 AM sharp.
                    </p>
                  </div>
                  <div class="bg-white/95 p-3 rounded-xl border border-blue-100 space-y-1 shadow-2xs">
                    <span class="font-black text-slate-800 flex items-center gap-1.5">
                      <span>🌇</span> Evening Slot Closing (સાંજનો કટઓફ સમય):
                    </span>
                    <p class="text-slate-600 leading-normal">
                      Set cutoff to e.g. <strong class="text-emerald-700 bg-emerald-50 px-1 py-0.2 rounded font-black">18:30 (6:30 PM)</strong>. Evening orders & customer edits lock at 6:30 PM, after which tomorrow's slots open automatically.
                    </p>
                  </div>
                </div>
                <div class="flex items-center gap-1.5 text-[11px] text-amber-900 bg-amber-50/90 border border-amber-200 p-2.5 rounded-xl">
                  <span class="text-base shrink-0">🔒</span>
                  <span><strong>After Slot Cutoff Passes:</strong> Customer edit & delete buttons are automatically locked on the website, displaying: <em>"Cutoff closing time has passed. Please contact Chandreshbhai at +91 {{ settingsForm.support_phone || '9876543210' }} to edit or cancel this order."</em></span>
                </div>
              </div>

              <div class="bg-emerald-50/70 border border-emerald-200 p-3 rounded-2xl flex items-center justify-between text-xs">
                <div>
                  <span class="font-bold text-emerald-950 block">Same-Day Orders Global Cutoff (સાંજના ઓર્ડર માટે છેલ્લો સમય):</span>
                  <span class="text-[11px] text-emerald-700">After this time, customers are automatically shown advance delivery slots for Tomorrow.</span>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                  <input 
                    v-model="settingsForm.same_day_cutoff_time" 
                    type="time" 
                    class="px-2.5 py-1 text-xs font-bold bg-white border border-emerald-300 rounded-xl outline-hidden text-emerald-900 cursor-pointer"
                  />
                </div>
              </div>

              <!-- List of Individual Slots with Dedicated Cutoff Time Pickers -->
              <div class="space-y-2.5 pt-1">
                <div 
                  v-for="(slot, sIdx) in settingsForm.delivery_slots" 
                  :key="sIdx"
                  class="p-3 sm:p-3.5 bg-slate-50/90 rounded-2xl border border-slate-200 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5"
                >
                  <div class="flex-1 min-w-0">
                    <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Slot Label / Description (સ્લોટ નામ)</label>
                    <input 
                      v-model="slot.name" 
                      type="text" 
                      placeholder="Slot Name (e.g. Morning Slot 7:30 AM - 10:00 AM)" 
                      class="w-full px-3 py-1.5 text-xs font-bold bg-white border border-slate-200 rounded-xl outline-hidden focus:border-emerald-500"
                    />
                  </div>

                  <div class="flex items-center gap-2 shrink-0 self-end md:self-center flex-wrap">
                    <!-- Individual Cutoff Time Input -->
                    <div>
                      <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Closing Cutoff Time</label>
                      <div class="flex items-center gap-1 bg-white px-2.5 py-1 rounded-xl border border-slate-200">
                        <span class="text-[11px] text-slate-500 font-bold">⏰</span>
                        <input 
                          v-model="slot.cutoff" 
                          type="time" 
                          class="text-xs font-black outline-hidden text-emerald-900 cursor-pointer w-22"
                          title="Individual Cutoff Time for this slot"
                        />
                      </div>
                    </div>

                    <!-- Active / Inactive Toggle -->
                    <div class="self-end">
                      <button 
                        type="button" 
                        @click="slot.active = !slot.active"
                        :class="slot.active ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer transition-all shadow-2xs"
                      >
                        {{ slot.active ? 'Active' : 'Inactive' }}
                      </button>
                    </div>

                    <!-- Remove Slot -->
                    <div class="self-end">
                      <button 
                        type="button" 
                        @click="removeDeliverySlot(sIdx)"
                        class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 border border-rose-200 text-xs font-bold px-2.5 py-1.5 rounded-xl cursor-pointer transition-all"
                        title="Delete slot"
                      >
                        ✕
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- DAY-SPECIFIC SLOT AVAILABILITY (E.G. TURN OFF ONLY TOMORROW MORNING SLOT) -->
              <div class="mt-4 pt-4 border-t border-slate-200 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                  <div>
                    <h4 class="text-sm font-extrabold text-slate-800 flex items-center gap-1.5">
                      <span>⚡</span>
                      <span>Quick Slot Control for Today & Tomorrow (આજે અને આવતીકાલે સ્લોટ ચાલુ / બંધ નિયંત્રણ)</span>
                    </h4>
                    <p class="text-[11px] text-slate-500">
                      Want to turn off only Tomorrow's Morning Slot, but keep Evening Slot open? Toggle individual slots below with 1 tap.
                    </p>
                  </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                  <!-- Today's Slots Control -->
                  <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-black text-slate-800 flex items-center gap-1.5">
                        <span>☀️</span> Today's Slots (આજના સ્લોટ)
                      </span>
                      <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">Today</span>
                    </div>
                    <div class="space-y-1.5">
                      <div 
                        v-for="s in (settingsForm.delivery_slots || []).filter(sl => sl.active)" 
                        :key="'today_' + s.name"
                        class="p-2 bg-white rounded-xl border border-slate-200 flex items-center justify-between gap-2 text-xs"
                      >
                        <span class="font-bold text-slate-800 truncate">{{ s.name }}</span>
                        <button 
                          type="button" 
                          @click="toggleSlotForToday(s.name)"
                          :class="isSlotDisabledToday(s.name) ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                          class="px-2.5 py-1 rounded-lg text-[11px] font-black cursor-pointer transition-all shrink-0 active:scale-95 shadow-2xs"
                        >
                          {{ isSlotDisabledToday(s.name) ? '🔴 OFF (બંધ છે)' : '🟢 OPEN (ચાલુ છે)' }}
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Tomorrow's Slots Control -->
                  <div class="bg-amber-50/60 p-3.5 rounded-2xl border border-amber-200/80 space-y-2">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-black text-slate-800 flex items-center gap-1.5">
                        <span>🌅</span> Tomorrow's Slots (આવતીકાલના સ્લોટ)
                      </span>
                      <span class="text-[10px] bg-amber-200 text-amber-900 font-bold px-2 py-0.5 rounded-full">Tomorrow</span>
                    </div>
                    <div class="space-y-1.5">
                      <div 
                        v-for="s in (settingsForm.delivery_slots || []).filter(sl => sl.active)" 
                        :key="'tomorrow_' + s.name"
                        class="p-2 bg-white rounded-xl border border-slate-200 flex items-center justify-between gap-2 text-xs"
                      >
                        <span class="font-bold text-slate-800 truncate">{{ s.name }}</span>
                        <button 
                          type="button" 
                          @click="toggleSlotForTomorrow(s.name)"
                          :class="isSlotDisabledTomorrow(s.name) ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-600 hover:bg-emerald-700 text-white'"
                          class="px-2.5 py-1 rounded-lg text-[11px] font-black cursor-pointer transition-all shrink-0 active:scale-95 shadow-2xs"
                        >
                          {{ isSlotDisabledTomorrow(s.name) ? '🔴 OFF (બંધ છે)' : '🟢 OPEN (ચાલુ છે)' }}
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Custom Future Date Specific Slot Override -->
                <div class="bg-slate-50/80 p-3.5 rounded-2xl border border-slate-200 space-y-2.5 mt-2">
                  <span class="text-xs font-black text-slate-800 flex items-center gap-1.5">
                    <span>🗓️</span> Custom Date Slot Override (કોઈ ચોક્કસ તારીખે સ્લોટ બંધ કરવો)
                  </span>
                  <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <input 
                      v-model="newSlotOverrideDate" 
                      type="date" 
                      class="px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-bold cursor-pointer"
                    />
                    <select 
                      v-model="newSlotOverrideName" 
                      class="px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-bold cursor-pointer"
                    >
                      <option value="">Select Slot to Turn OFF</option>
                      <option v-for="s in (settingsForm.delivery_slots || []).filter(sl => sl.active)" :key="s.name" :value="s.name">
                        {{ s.name }}
                      </option>
                    </select>
                    <button 
                      type="button" 
                      @click="addSlotDateOverride"
                      class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-3 py-1.5 rounded-xl cursor-pointer transition-all shrink-0 active:scale-95 shadow-2xs"
                    >
                      + Add Date Override
                    </button>
                  </div>

                  <!-- Active Date Overrides List -->
                  <div v-if="Array.isArray(settingsForm.slot_date_overrides) && settingsForm.slot_date_overrides.length > 0" class="pt-1 space-y-1">
                    <span class="text-[10px] text-slate-400 font-bold block">Active Date-Specific Overrides:</span>
                    <div class="flex flex-wrap gap-1.5">
                      <div 
                        v-for="(ov, ovIdx) in settingsForm.slot_date_overrides" 
                        :key="ovIdx"
                        class="bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-bold px-2.5 py-1 rounded-xl flex items-center gap-1.5"
                      >
                        <span>🔴 {{ ov.date }}: {{ ov.slot_name }}</span>
                        <button 
                          type="button" 
                          @click="removeSlotDateOverride(ovIdx)"
                          class="text-rose-500 hover:text-rose-700 ml-1 font-black cursor-pointer"
                          title="Remove override"
                        >
                          ✕
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- SECTION B: GUNDAVADI PICKUP HUB & PER-KM DISTANCE CHARGING -->
            <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200 shadow-2xs space-y-4">
              <div>
                <h3 class="text-base font-extrabold text-slate-800">Pickup Hub & Per-KM Delivery Fee</h3>
                <p class="text-xs text-slate-500 mt-0.5">Delivery charge will be automatically calculated based on road km distance from Gundavadi Hub.</p>
              </div>

              <form @submit.prevent="saveStoreSettings" class="space-y-4 pt-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pickup Hub Name *</label>
                    <input 
                      v-model="settingsForm.hub_name" 
                      type="text" 
                      required 
                      class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-bold"
                    />
                  </div>

                  <!-- Free Delivery Offer Switch -->
                  <div class="bg-slate-50/90 p-3 rounded-2xl border border-slate-200 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                      <label class="text-xs font-bold text-slate-800">Offer Free Delivery Scheme?</label>
                      <button 
                        type="button" 
                        @click="settingsForm.enable_free_delivery = !settingsForm.enable_free_delivery"
                        :class="settingsForm.enable_free_delivery ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700'"
                        class="px-2.5 py-1 rounded-xl text-[11px] font-black shadow-2xs cursor-pointer shrink-0 transition-colors"
                      >
                        {{ settingsForm.enable_free_delivery ? '✓ Active' : '✕ Disabled' }}
                      </button>
                    </div>
                    
                    <div v-if="settingsForm.enable_free_delivery" class="mt-2 space-y-2.5">
                      <div>
                        <label class="block text-[11px] font-bold text-emerald-950 mb-1">Default / Above Max KM Min Order (₹) *</label>
                        <input 
                          v-model.number="settingsForm.free_delivery_min_order" 
                          type="number" 
                          required 
                          placeholder="499" 
                          class="w-full px-2.5 py-1.5 text-xs bg-white border border-emerald-300 rounded-xl focus:border-emerald-500 outline-hidden font-bold text-emerald-700"
                        />
                      </div>

                      <!-- Distance-Wise Free Delivery Slabs -->
                      <div class="pt-1.5 border-t border-slate-200 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                          <span class="text-[11px] font-extrabold text-slate-700">Distance-Wise Free Delivery (KM → ₹)</span>
                          <button 
                            type="button" 
                            @click="addFreeDeliverySlab"
                            class="text-[10px] font-black bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-lg cursor-pointer"
                          >
                            + Add Slab
                          </button>
                        </div>

                        <div 
                          v-for="(slab, sIdx) in (settingsForm.free_delivery_slabs || [])" 
                          :key="sIdx"
                          class="grid grid-cols-12 gap-1.5 items-center bg-white p-1.5 rounded-xl border border-slate-200"
                        >
                          <div class="col-span-3">
                            <input v-model.number="slab.min_km" type="number" step="0.1" min="0" placeholder="From" class="w-full px-1.5 py-1 text-[11px] border border-slate-200 rounded-lg text-center font-bold" title="From KM" />
                          </div>
                          <div class="col-span-1 text-center text-[10px] font-bold text-slate-400">–</div>
                          <div class="col-span-3">
                            <input v-model.number="slab.max_km" type="number" step="0.1" min="0" placeholder="To" class="w-full px-1.5 py-1 text-[11px] border border-slate-200 rounded-lg text-center font-bold" title="To KM" />
                          </div>
                          <div class="col-span-4 flex items-center gap-1">
                            <span class="text-[10px] font-bold text-emerald-700">₹</span>
                            <input v-model.number="slab.min_order" type="number" min="0" placeholder="299" class="w-full px-1.5 py-1 text-[11px] border border-emerald-200 rounded-lg text-center font-black text-emerald-800" title="Min Order ₹ for Free Delivery" />
                          </div>
                          <div class="col-span-1 text-right">
                            <button type="button" @click="removeFreeDeliverySlab(sIdx)" class="text-rose-500 hover:text-rose-700 text-xs font-black px-1 cursor-pointer" title="Remove">✕</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div v-else class="mt-1 text-[10px] text-rose-700 font-semibold">
                      ✕ Distance delivery fee applies on every order.
                    </div>
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-3 bg-emerald-50/50 p-3 rounded-2xl border border-emerald-100">
                  <div>
                    <label class="block text-xs font-bold text-emerald-900 mb-1">Gundavadi Lat</label>
                    <input 
                      v-model.number="settingsForm.hub_latitude" 
                      type="number" 
                      step="0.0001" 
                      required 
                      class="w-full px-2.5 py-1.5 text-xs bg-white border border-emerald-200 rounded-xl outline-hidden font-mono"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-emerald-900 mb-1">Gundavadi Lng</label>
                    <input 
                      v-model.number="settingsForm.hub_longitude" 
                      type="number" 
                      step="0.0001" 
                      required 
                      class="w-full px-2.5 py-1.5 text-xs bg-white border border-emerald-200 rounded-xl outline-hidden font-mono"
                    />
                  </div>
                </div>

                <!-- Per-KM Rates -->
                <div class="grid grid-cols-3 gap-2.5">
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Base Distance (km)</label>
                    <input 
                      v-model.number="settingsForm.delivery_base_km" 
                      type="number" 
                      step="0.5" 
                      required 
                      class="w-full px-2.5 py-2 text-xs border border-slate-300 rounded-xl outline-hidden text-center font-bold"
                    />
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Base Fee (₹)</label>
                    <input 
                      v-model.number="settingsForm.delivery_base_fee" 
                      type="number" 
                      required 
                      class="w-full px-2.5 py-2 text-xs border border-slate-300 rounded-xl outline-hidden text-center font-bold"
                    />
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Extra Per-KM (₹)</label>
                    <input 
                      v-model.number="settingsForm.delivery_per_km_fee" 
                      type="number" 
                      required 
                      class="w-full px-2.5 py-2 text-xs border border-slate-300 rounded-xl outline-hidden text-center font-bold"
                    />
                  </div>
                </div>
                <p class="text-[10px] text-slate-500">
                  Formula: First {{ settingsForm.delivery_base_km }} km = ₹{{ settingsForm.delivery_base_fee }}. Each additional km = +₹{{ settingsForm.delivery_per_km_fee }}/km.
                  <span v-if="settingsForm.enable_free_delivery" class="text-emerald-700 font-bold"> Orders above ₹{{ settingsForm.free_delivery_min_order }} get FREE delivery!</span>
                  <span v-else class="text-rose-700 font-bold"> (Free delivery is disabled — per-KM delivery fee charged on all orders).</span>
                </p>

                <!-- Support Numbers -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">💬 Support / Contact Mobile</label>
                    <input 
                      v-model="settingsForm.whatsapp_number" 
                      type="tel" 
                      maxlength="10" 
                      required 
                      class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl outline-hidden font-bold"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">📞 Helpline Phone</label>
                    <input 
                      v-model="settingsForm.support_phone" 
                      type="tel" 
                      maxlength="10" 
                      required 
                      class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl outline-hidden font-bold"
                    />
                  </div>
                </div>

                <!-- SECTION 3: SMS & OTP VERIFICATION SETTINGS (MSG91 INTEGRATION) -->
                <div class="border-t border-slate-200 pt-5 space-y-4">
                  <div class="flex items-start justify-between gap-3">
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="text-xl">📲</span>
                        <h4 class="text-sm font-extrabold text-slate-800">OTP SMS Provider & Verification</h4>
                      </div>
                      <p class="text-[11px] text-slate-500 mt-0.5">
                        Choose between Live MSG91 SMS gateway or Free Local Demo mode.
                      </p>
                    </div>

                    <span 
                      :class="settingsForm.otp_mode === 'msg91' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-amber-100 text-amber-800 border-amber-300'"
                      class="text-[10px] font-black px-2.5 py-1 rounded-full border uppercase tracking-wider shrink-0"
                    >
                      {{ settingsForm.otp_mode === 'msg91' ? '🟢 Live MSG91' : '🟡 Demo Mode' }}
                    </span>
                  </div>

                  <!-- Mode Selection Cards -->
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div 
                      @click="settingsForm.otp_mode = 'demo'"
                      :class="settingsForm.otp_mode === 'demo' ? 'border-amber-400 bg-amber-50/60 ring-2 ring-amber-400/20' : 'border-slate-200 bg-white hover:bg-slate-50'"
                      class="p-3 rounded-2xl border-2 cursor-pointer transition-all space-y-1 select-none"
                    >
                      <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-slate-900">🟡 Demo Mode (Local)</span>
                        <span v-if="settingsForm.otp_mode === 'demo'" class="text-xs text-amber-700 font-bold">✓ Selected</span>
                      </div>
                      <p class="text-[11px] text-slate-500 leading-relaxed">
                        Fast offline testing with auto-hinted test OTP. Zero SMS cost for local testing.
                      </p>
                    </div>

                    <div 
                      @click="settingsForm.otp_mode = 'msg91'"
                      :class="settingsForm.otp_mode === 'msg91' ? 'border-emerald-500 bg-emerald-50/60 ring-2 ring-emerald-500/20' : 'border-slate-200 bg-white hover:bg-slate-50'"
                      class="p-3 rounded-2xl border-2 cursor-pointer transition-all space-y-1 select-none"
                    >
                      <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-slate-900">🟢 Live MSG91 SMS</span>
                        <span v-if="settingsForm.otp_mode === 'msg91'" class="text-xs text-emerald-700 font-bold">✓ Selected</span>
                      </div>
                      <p class="text-[11px] text-slate-500 leading-relaxed">
                        Sends real 4-digit SMS OTP to customer mobile via MSG91 API gateway.
                      </p>
                    </div>
                  </div>

                  <!-- MSG91 Key Inputs -->
                  <div class="bg-slate-50/80 p-3.5 rounded-2xl border border-slate-200 space-y-3">
                    <div>
                      <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-bold text-slate-700">MSG91 Auth Key</label>
                        <button 
                          type="button" 
                          @click="showMsg91Key = !showMsg91Key" 
                          class="text-[10px] text-emerald-700 font-bold hover:underline cursor-pointer"
                        >
                          {{ showMsg91Key ? 'Hide Key' : 'Show Key' }}
                        </button>
                      </div>
                      <input 
                        v-model="settingsForm.msg91_auth_key" 
                        :type="showMsg91Key ? 'text' : 'password'"
                        placeholder="Enter MSG91 Auth Key (e.g. 436798A...)" 
                        class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-mono focus:border-emerald-500 font-bold"
                      />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                      <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">MSG91 Widget ID</label>
                        <input 
                          v-model="settingsForm.msg91_widget_id" 
                          type="text" 
                          placeholder="e.g. 3669756c..." 
                          class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-mono focus:border-emerald-500 font-bold"
                        />
                      </div>
                      <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">OTP Template ID</label>
                        <input 
                          v-model="settingsForm.msg91_template_id" 
                          type="text" 
                          placeholder="e.g. 573619T..." 
                          class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-mono focus:border-emerald-500 font-bold"
                        />
                      </div>
                      <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Sender ID / Header</label>
                        <input 
                          v-model="settingsForm.msg91_sender_id" 
                          type="text" 
                          placeholder="e.g. BFMART" 
                          maxlength="6"
                          class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-bold focus:border-emerald-500 uppercase"
                        />
                      </div>
                    </div>

                    <!-- Test SMS Tool inside Settings -->
                    <div class="pt-2 border-t border-slate-200">
                      <span class="text-[11px] font-bold text-slate-700 block mb-1">🧪 Test Live SMS Delivery:</span>
                      <div class="flex items-center gap-2">
                        <input 
                          v-model="testSmsPhone" 
                          type="tel" 
                          maxlength="10" 
                          placeholder="Enter 10-digit phone (e.g. 9876543210)" 
                          class="flex-1 px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-xl outline-hidden font-bold"
                        />
                        <button 
                          type="button" 
                          @click="sendTestSms" 
                          :disabled="testSmsLoading || !testSmsPhone"
                          class="bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 text-white font-bold text-xs px-3.5 py-1.5 rounded-xl cursor-pointer transition-all shrink-0 flex items-center gap-1 shadow-2xs"
                        >
                          <span v-if="testSmsLoading" class="inline-block w-3 h-3 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                          <span>Send Test SMS</span>
                        </button>
                      </div>
                      <div 
                        v-if="testSmsMessage" 
                        class="text-xs font-bold mt-2 p-2.5 rounded-xl border flex items-center gap-2 shadow-2xs"
                        :class="testSmsMessage.includes('✅') ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : (testSmsMessage.includes('⚠️') ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-rose-50 border-rose-300 text-rose-900')"
                      >
                        <span>{{ testSmsMessage }}</span>
                      </div>
                    </div>
                  </div>
                </div>

                <button 
                  type="submit" 
                  :disabled="settingsSaving"
                  class="w-full py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
                >
                  <span v-if="settingsSaving" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                  <span>Save All Store, Delivery & OTP Configurations ✓</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- CASE B: CUSTOMER STOREFRONT (/) - REDESIGNED HEADER & COLORS   -->
    <!-- ============================================================== -->
    <div v-else class="flex-1 flex flex-col min-h-screen">
      
      <!-- STORE TEMPORARILY CLOSED ALERT BANNER -->
      <div 
        v-if="storeSettings.is_store_closed" 
        class="text-white px-3 sm:px-6 py-2.5 shadow-md"
        :class="storeSettings.store_closure_type === 'tomorrow_only' ? 'bg-amber-600' : (storeSettings.store_closure_type === 'custom_range' ? 'bg-purple-700' : 'bg-rose-600')"
      >
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm">
          <div class="flex items-center gap-2 text-center sm:text-left flex-wrap justify-center sm:justify-start">
            <span 
              class="bg-white text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider"
              :class="storeSettings.store_closure_type === 'tomorrow_only' ? 'text-amber-800' : (storeSettings.store_closure_type === 'custom_range' ? 'text-purple-900' : 'text-rose-800')"
            >
              {{ storeSettings.store_closure_type === 'tomorrow_only' ? '📅 TOMORROW CLOSED (કાલે રજા)' : (storeSettings.store_closure_type === 'custom_range' ? '📅 SCHEDULED HOLIDAY (તારીખ મુજબ રજા)' : (storeSettings.store_closure_type === 'holiday_advance' ? '🏖️ MARKET HOLIDAY (રજા છે)' : '🛑 STORE CLOSED (રજા છે)')) }}
            </span>
            <span class="font-bold">
              {{ storeSettings.store_closed_reason || 'Market Holiday / આવતીકાલે રજા રહેશે' }}
              <span v-if="storeSettings.store_closure_type === 'custom_range' && storeSettings.closure_start_date" class="text-purple-200 ml-1 font-semibold">
                ({{ storeSettings.closure_start_date }} થી {{ storeSettings.closure_end_date }})
              </span>
            </span>
          </div>
          <div 
            class="flex items-center gap-2 px-3 py-1 rounded-xl text-xs font-bold shrink-0"
            :class="storeSettings.store_closure_type === 'tomorrow_only' ? 'bg-amber-800/80' : (storeSettings.store_closure_type === 'custom_range' ? 'bg-purple-900/80' : 'bg-rose-800/90')"
          >
            <span>⏰ {{ storeSettings.store_closure_type === 'tomorrow_only' ? 'Deliveries Resume:' : 'Orders Resume:' }}</span>
            <span class="text-amber-200 font-black">{{ storeSettings.store_reopen_date || 'Next delivery window' }}</span>
            <span v-if="storeSettings.allow_advance_orders" class="bg-emerald-600 text-white text-[10px] px-2 py-0.5 rounded-md ml-1 font-extrabold">Advance Booking Open ✓</span>
          </div>
        </div>
      </div>

      <!-- Crisp, Aesthetic Top Announcement Bar (Fixes Image 2) -->
      <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-green-800 text-white px-3 sm:px-6 py-2 shadow-xs">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-1.5 text-[11px] sm:text-xs">
          
          <!-- Hub Location & Delivery Slots -->
          <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-start">
            <span class="bg-amber-400 text-amber-950 px-2 py-0.5 rounded-full font-black flex items-center gap-1 text-[10px]">
              <span>📍</span> Gundavadi Hub, Rajkot
            </span>
            <span class="font-bold text-white">
              Chandreshbhai (ટામેટા વાળા) • ગુંદાવડીનો ભરોસો
            </span>
            <span class="hidden md:inline text-emerald-200">•</span>
            <span class="text-emerald-100 font-medium hidden sm:inline">
              🌅 Morning (7:30–10:00 AM) • 🌇 Night (7:00–10:00 PM)
            </span>
          </div>

          <!-- Phone Helpline Only (No messy WhatsApp order button) -->
          <div class="flex items-center gap-3">
            <a 
              :href="'tel:' + (storeSettings.support_phone || '9876543210')" 
              class="text-emerald-100 hover:text-white flex items-center gap-1 font-bold transition-colors"
            >
              <span>📞 Helpline: +91 {{ storeSettings.support_phone || '9876543210' }}</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Modern Customer Navbar (Responsive, Clean & No Cutoff) -->
      <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-2xs">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6">
          <div class="flex items-center justify-between h-13 sm:h-16 gap-1.5 sm:gap-3">
            
            <!-- Brand Logo -->
            <div class="flex items-center gap-1.5 sm:gap-2 cursor-pointer select-none shrink-0" @click="resetFilters">
              <img src="/favicon.svg" alt="Balaji Fresh Mart" class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl shadow-xs shadow-emerald-200 shrink-0" />
              <div>
                <div class="flex items-center gap-1">
                  <span class="font-black text-sm sm:text-lg tracking-tight text-slate-900 whitespace-nowrap">Balaji Fresh</span>
                  <span class="bg-emerald-100 text-emerald-800 text-[8px] sm:text-[9px] font-black px-1.5 py-0.2 rounded uppercase">Mart</span>
                </div>
                <p class="text-[9px] sm:text-[10px] text-emerald-700 font-bold hidden md:block">Gundavadi, Rajkot • Chandreshbhai (ટામેટા વાળા)</p>
              </div>
            </div>

            <!-- Blinkit-Style Header Delivery Address Selector (Desktop / Tablet) -->
            <button
              type="button"
              @click="openLocationModal"
              class="hidden md:flex items-center gap-2 bg-emerald-50/90 hover:bg-emerald-100 border border-emerald-200/80 px-3 py-1.5 rounded-2xl text-left cursor-pointer transition-all max-w-[230px] lg:max-w-[270px] shrink-0"
              title="Change or add delivery address"
            >
              <span class="text-sm shrink-0">📍</span>
              <div class="min-w-0 leading-tight">
                <span class="text-[9px] uppercase tracking-wider font-extrabold text-emerald-700 block">
                  {{ hasSavedLocation ? `Delivering to (${customerDistanceKm} km)` : 'Delivery Location' }}
                </span>
                <span class="text-xs font-black text-slate-900 truncate block">
                  {{ hasSavedLocation ? savedLocationLabel : 'Set Delivery Address' }}
                </span>
              </div>
              <span class="text-[10px] text-emerald-700 font-black ml-0.5 shrink-0">▾</span>
            </button>

            <!-- Auto-Search Bar in Top Header (Desktop & Tablet) -->
            <div class="hidden sm:block flex-1 max-w-sm lg:max-w-md mx-3 relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                <span v-if="isProductSearching" class="inline-block w-3.5 h-3.5 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin"></span>
                <span v-else>🔍</span>
              </span>
              <input 
                v-model="searchQuery" 
                @input="if(customerView !== 'shop') goToShop(); debounceSearchProducts()"
                type="text" 
                placeholder="Search fresh vegetables & fruits..." 
                class="w-full pl-8.5 pr-7 py-1.5 text-xs bg-slate-100/90 focus:bg-white border border-slate-200 focus:border-emerald-500 rounded-xl outline-hidden focus:ring-2 focus:ring-emerald-100 transition-all placeholder-slate-400 font-medium"
              />
              <button 
                v-if="searchQuery" 
                type="button"
                @click="clearProductSearch" 
                class="absolute inset-y-0 right-0 pr-2 flex items-center text-xs text-slate-400 hover:text-slate-600 font-bold cursor-pointer"
                title="Clear"
              >
                ✕
              </button>
            </div>

            <!-- Right Actions: My Orders + Sign In/Profile + Cart (Optimized for Small Mobile Screens) -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
              <!-- Direct My Orders Button in Top Header -->
              <button 
                @click="goToMyOrders" 
                class="flex items-center gap-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 px-2 sm:px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer transition-all shadow-2xs"
                title="View your orders & live delivery status"
              >
                <span class="text-sm">📦</span>
                <span class="hidden sm:inline font-extrabold">My Orders</span>
                <span v-if="currentUser && customerOrders.length > 0" class="bg-emerald-600 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center">
                  {{ customerOrders.length }}
                </span>
              </button>

              <!-- Customer Profile -->
              <div v-if="currentUser">
                <button 
                  @click="openProfileModal" 
                  class="flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-800 p-1 sm:px-2.5 sm:py-1.5 rounded-xl text-xs font-semibold border border-slate-200 cursor-pointer"
                >
                  <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] sm:text-[11px] font-bold">
                    {{ currentUser.name.charAt(0).toUpperCase() }}
                  </span>
                  <span class="hidden md:inline font-bold">{{ currentUser.name.split(' ')[0] }}</span>
                </button>
              </div>

              <div v-else>
                <button 
                  @click="openAuthModal()" 
                  class="bg-slate-100 hover:bg-slate-200 text-slate-700 p-2 sm:px-2.5 sm:py-1.5 rounded-xl text-xs font-bold border border-slate-200 cursor-pointer flex items-center gap-1"
                  title="Sign In"
                >
                  <span>👤</span>
                  <span class="hidden sm:inline">Sign In</span>
                </button>
              </div>

              <!-- Cart Button -->
              <button 
                id="header-cart-btn"
                @click="goToCart" 
                :class="cartBump ? 'bfm-cart-pop' : ''"
                class="relative bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-2.5 sm:px-4 py-1.5 rounded-xl text-xs font-extrabold flex items-center gap-1 shadow-sm shadow-emerald-200 transition-all cursor-pointer"
              >
                <span>🛍️</span>
                <span class="bg-white text-emerald-800 font-black px-1.5 py-0.2 rounded-full text-[10px] sm:text-[11px]">
                  {{ cartTotalCount }}
                </span>
                <span class="hidden sm:inline border-l border-emerald-400/80 pl-1.5">
                  ₹{{ cartTotalPrice }}
                </span>
              </button>
            </div>
          </div>
        </div>

        <!-- Blinkit-Style Highlighted Sticky Delivery Address Bar (Mobile) -->
        <div 
          @click="openLocationModal"
          :class="hasSavedLocation ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200'"
          class="md:hidden border-t px-3 py-2 flex items-center justify-between gap-2.5 cursor-pointer active:opacity-90 transition-colors"
        >
          <div class="flex items-center gap-2 min-w-0">
            <span 
              :class="hasSavedLocation ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white animate-pulse'"
              class="w-7 h-7 rounded-xl flex items-center justify-center text-xs shrink-0 shadow-xs"
            >📍</span>
            <div class="min-w-0 leading-tight">
              <div class="flex items-center gap-1.5">
                <span 
                  :class="hasSavedLocation ? 'text-emerald-800' : 'text-amber-900'"
                  class="text-[9px] font-black uppercase tracking-wider"
                >
                  {{ hasSavedLocation ? 'Delivering To' : 'Set Delivery Location' }}
                </span>
                <span 
                  v-if="hasSavedLocation" 
                  class="text-[9px] font-black bg-emerald-600 text-white px-1.5 py-0.2 rounded-md"
                >
                  {{ customerDistanceKm }} km
                </span>
              </div>
              <p class="text-xs font-black text-slate-900 truncate">
                <template v-if="hasSavedLocation">
                  {{ savedLocationLabel }}
                </template>
                <template v-else>
                  {{ currentUser ? 'Tap to pin address & check free delivery' : 'Sign in & set your delivery address' }}
                </template>
              </p>
            </div>
          </div>
          <span 
            :class="hasSavedLocation ? 'bg-white text-emerald-800 border-emerald-300' : 'bg-emerald-600 text-white border-emerald-600'"
            class="text-[11px] font-black border px-2.5 py-1 rounded-xl shrink-0 shadow-2xs"
          >
            {{ hasSavedLocation ? 'Change ▾' : 'Set Now →' }}
          </span>
        </div>
      </header>

      <!-- ACTIVE ORDER EDITING STRIP (SEAMLESS INLINE NO MODAL) -->
      <div v-if="editingCustomerOrder" class="bg-amber-400 text-amber-950 px-4 py-2.5 shadow-md flex items-center justify-between gap-3 text-xs sm:text-sm font-bold sticky top-0 z-40 border-b border-amber-500 animate-in slide-in-from-top duration-150">
        <div class="flex items-center gap-2 min-w-0">
          <span class="text-base shrink-0 animate-pulse">✏️</span>
          <span class="truncate">
            Editing Order <strong class="font-black text-amber-950">#{{ editingCustomerOrder.order_code }}</strong> (Slot: {{ editingCustomerOrder.slot }}) — Add or modify items, then confirm!
          </span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button @click="goToCart" v-if="customerView !== 'cart' && customerView !== 'checkout'" class="bg-amber-950 text-white px-3 py-1 rounded-xl text-xs hover:bg-black transition-colors cursor-pointer">
            View Basket ({{ cartTotalCount }})
          </button>
          <button @click="cancelOrderEditing" class="bg-white hover:bg-amber-100 text-amber-950 px-2.5 py-1 rounded-xl text-xs transition-colors border border-amber-300 cursor-pointer">
            Cancel Edit ✕
          </button>
        </div>
      </div>

      <!-- Store Body Content -->
      <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 py-3 sm:py-6 pb-28 md:pb-12">
        
        <!-- ============================================================== -->
        <!-- VIEW 1: SHOPPING CATALOG & FARM FRESH VEGETABLES               -->
        <!-- ============================================================== -->
        <div v-if="customerView === 'shop'">
          <!-- PROMOTIONAL HERO BANNER -->
          <section class="mb-5 sm:mb-8 rounded-3xl bg-linear-to-r from-emerald-900 via-emerald-800 to-green-900 text-white p-4 sm:p-8 shadow-xl relative overflow-hidden">
          <div class="absolute -right-6 -bottom-6 w-48 sm:w-72 h-48 sm:h-72 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>

          <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="max-w-xl">
              <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="bg-amber-400 text-amber-950 text-[10px] sm:text-xs font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                  📍 GUNDAVADI HUB, RAJKOT
                </span>
                <span class="bg-emerald-700/80 text-emerald-100 text-[10px] sm:text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-500/40 inline-flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full bg-emerald-300 animate-ping inline-block"></span>
                  <span>🍅 Chandreshbhai (ટામેટા વાળા) • Fresh Daily</span>
                </span>
                <span class="text-amber-300 text-xs font-bold">ગુંદાવડીનો જાણીતો વિશ્વાસ</span>
              </div>
              <h1 class="text-xl sm:text-3xl lg:text-4xl font-black leading-tight mb-2">
                Pure Farm Vegetables & Fruits Handpicked Daily in Gundavadi
              </h1>
              <p class="text-emerald-100 text-xs sm:text-sm mb-4 leading-relaxed">
                Directly selected by <strong>Chandreshbhai (ટામેટા વાળા)</strong> from local Gujarat farms to our Gundavadi central hub. Fresh arrival at 5:00 PM. ડિલિવરી મોર્નિંગ ૭:૩૦-૧૦:૦૦ અને નાઇટ ૭:૦૦-૧૦:૦૦. રાજકોટવાસીઓનો વર્ષો જૂનો અતૂટ ભરોસો.
              </p>
              
              <div class="flex flex-wrap items-center gap-2 text-[11px] sm:text-xs font-bold">
                <span class="bg-white/15 backdrop-blur-xs px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                  🌅 Morning (7:30-10:00 AM)
                </span>
                <span class="bg-white/15 backdrop-blur-xs px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                  🌇 Night (7:00-10:00 PM)
                </span>
                <span class="bg-white/15 backdrop-blur-xs px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                  <template v-if="storeSettings.enable_free_delivery">
                    🚚 Free Delivery on ₹{{ activeFreeDeliveryMinOrder }}+ <span v-if="hasSavedLocation" class="text-amber-300 font-black">({{ customerDistanceKm }} km)</span>
                  </template>
                  <template v-else>
                    🛵 Per-KM Delivery from Hub
                  </template>
                </span>
              </div>
            </div>

            <div class="hidden md:flex items-center gap-3 bg-white/10 backdrop-blur-md p-3.5 rounded-2xl border border-white/20 shadow-lg shrink-0">
              <img 
                src="https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=150&q=80" 
                alt="ટામેટા" 
                class="w-16 h-16 rounded-xl object-cover shadow-md border border-white/30 bfm-float"
              />
              <img 
                src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=150&q=80" 
                alt="સફરજન" 
                class="w-16 h-16 rounded-xl object-cover shadow-md border border-white/30 bfm-float-delayed"
              />
              <img 
                src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=150&q=80" 
                alt="બટાકા" 
                class="w-16 h-16 rounded-xl object-cover shadow-md border border-white/30 bfm-float"
              />
            </div>
          </div>
        </section>

        <!-- GUNDAVADI HUB & FOUNDER TRUST CARD (CHANDRESHBHAI - TAMETA VADA) -->
        <section class="mb-5 sm:mb-8 bg-linear-to-r from-amber-50 via-emerald-50/40 to-white rounded-3xl p-4 sm:p-6 border-2 border-amber-200/80 shadow-sm relative overflow-hidden">
          <div class="flex flex-col md:flex-row items-center justify-between gap-4 sm:gap-6">
            <div class="flex items-start sm:items-center gap-3.5 sm:gap-4">
              <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-linear-to-tr from-amber-500 to-emerald-600 flex items-center justify-center text-white text-3xl shadow-md shrink-0">
                🍅
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h2 class="text-base sm:text-lg font-black text-slate-900">
                    Chandreshbhai (ટામેટા વાળા)
                  </h2>
                  <span class="bg-emerald-600 text-white text-[10px] font-black px-2 py-0.5 rounded-full uppercase">
                    Founder • Gundavadi Hub, Rajkot
                  </span>
                </div>
                <p class="text-xs sm:text-sm font-bold text-emerald-800 mt-0.5">
                  "જે શાક અમે અમારા પોતાના ઘરે ખાઈએ, એ જ શ્રેષ્ઠ શાક તમારા રસોડા સુધી પહોંચાડીએ છીએ."
                </p>
                <p class="text-[11px] sm:text-xs text-slate-600 mt-1 leading-relaxed">
                  Trusted for over 25 years at <strong>Gundavadi Main Market, Rajkot</strong>. Every evening at 5:00 PM, fresh harvest arrivals are personally inspected, cleaned, and graded by Chandreshbhai. Your trust is our guarantee.
                </p>
              </div>
            </div>

            <!-- Trust Highlights Badges -->
            <div class="grid grid-cols-3 gap-2 w-full md:w-auto shrink-0 text-center">
              <div class="bg-white/90 p-2 sm:p-2.5 rounded-xl border border-amber-200 shadow-2xs">
                <span class="text-base sm:text-lg block">🍅</span>
                <span class="text-[10px] font-bold text-slate-800 block">ટામેટા વાળા</span>
                <span class="text-[9px] text-slate-500">25+ Yrs Trust</span>
              </div>
              <div class="bg-white/90 p-2 sm:p-2.5 rounded-xl border border-emerald-200 shadow-2xs">
                <span class="text-base sm:text-lg block">📍</span>
                <span class="text-[10px] font-bold text-slate-800 block">ગુંદાવડી હબ</span>
                <span class="text-[9px] text-slate-500">Rajkot Base</span>
              </div>
              <div class="bg-white/90 p-2 sm:p-2.5 rounded-xl border border-amber-200 shadow-2xs">
                <span class="text-base sm:text-lg block">⚖️</span>
                <span class="text-[10px] font-bold text-slate-800 block">૧૦૦% શુદ્ધતા</span>
                <span class="text-[9px] text-slate-500">Fair Weight</span>
              </div>
            </div>
          </div>
        </section>

        <!-- DYNAMIC ACTIVE CATEGORIES SECTION -->
        <section class="mb-4 sm:mb-6" v-if="categories.length > 0">
          <div class="flex items-center justify-between mb-2.5 px-1">
            <h2 class="text-xs sm:text-base font-black text-slate-800 flex items-center gap-1.5">
              <span>🧺</span>
              <span>Shop by Category (કેટેગરી પસંદ કરો)</span>
            </h2>
            <span class="text-[11px] text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
              {{ filteredProducts.length }} items
            </span>
          </div>

          <!-- Horizontal Category Scroll (with safe padding to prevent border clipping) -->
          <div class="flex items-center gap-3 sm:gap-4 overflow-x-auto pt-3 pb-3.5 px-2.5 no-scrollbar scroll-smooth touch-scroll">
            
            <!-- Category 0: All Items -->
            <button 
              @click="selectedCategory = 'all'"
              class="flex flex-col items-center gap-1 shrink-0 cursor-pointer group select-none"
            >
              <div 
                :class="selectedCategory === 'all' 
                  ? 'border-2 border-emerald-600 ring-3 ring-emerald-500/20 shadow-md shadow-emerald-200/50' 
                  : 'border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 shadow-2xs'"
                class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl flex items-center justify-center overflow-hidden relative transition-all duration-200 bg-slate-50"
              >
                <img 
                  src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=300&q=80" 
                  alt="All Items" 
                  class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-300"
                  loading="lazy"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent flex items-end justify-center pb-1">
                  <span class="text-white text-[9px] font-black uppercase tracking-wider bg-black/40 backdrop-blur-2xs px-1.5 py-0.2 rounded">
                    ALL
                  </span>
                </div>
              </div>
              <span 
                :class="selectedCategory === 'all' ? 'text-emerald-700 font-extrabold' : 'text-slate-600 font-semibold'"
                class="text-[11px] sm:text-xs text-center max-w-[85px] truncate mt-0.5"
              >
                All Items
              </span>
            </button>

            <!-- Dynamic Active Categories -->
            <button 
              v-for="cat in categories" 
              :key="cat.id" 
              @click="selectedCategory = cat.slug"
              class="flex flex-col items-center gap-1 shrink-0 cursor-pointer group select-none"
            >
              <div 
                :class="selectedCategory === cat.slug 
                  ? 'border-2 border-emerald-600 ring-3 ring-emerald-500/20 shadow-md shadow-emerald-200/50' 
                  : 'border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 shadow-2xs'"
                class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl flex items-center justify-center overflow-hidden relative transition-all duration-200 bg-slate-50"
              >
                <img 
                  v-if="cat.image" 
                  :src="cat.image" 
                  :alt="cat.name"
                  class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-300"
                  loading="lazy"
                />
                <span v-else class="text-2xl sm:text-3xl">{{ cat.icon || '🥬' }}</span>
              </div>
              <span 
                :class="selectedCategory === cat.slug ? 'text-emerald-700 font-extrabold' : 'text-slate-600 font-semibold'"
                class="text-[11px] sm:text-xs text-center max-w-[95px] truncate mt-0.5"
                :title="cat.name"
              >
                {{ cat.name }}
              </span>
            </button>
          </div>
        </section>

        <!-- SEARCH BAR & SECTION HEADER (PROMINENTLY PLACED ABOVE ITEM LIST) -->
        <div class="mb-4 sm:mb-6 bg-white p-3.5 sm:p-4 rounded-3xl border border-slate-200/90 shadow-2xs">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            
            <!-- Category Title & Items Count -->
            <div class="flex items-center gap-2">
              <span class="text-xl">🥬</span>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h3 class="text-sm sm:text-base font-black text-slate-800">
                    {{ selectedCategory === 'all' ? 'Fresh Vegetables & Fruits (તાજા શાકભાજી અને ફળો)' : (categories.find(c => c.slug === selectedCategory)?.name || 'Fresh Items') }}
                  </h3>
                  <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-2 py-0.5 rounded-full">
                    {{ filteredProducts.length }} items
                  </span>
                </div>
                <p class="text-[11px] text-slate-500 font-medium hidden sm:block">
                  Handpicked daily from Gujarat farms to Gundavadi Hub • Graded by Chandreshbhai (ટામેટા વાળા)
                </p>
              </div>
            </div>

            <!-- Prominent Search Bar (Above Item List - Auto Search with Debounce) -->
            <div class="w-full md:w-80 lg:w-96 relative">
              <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-sm">
                <span v-if="isProductSearching" class="inline-block w-4 h-4 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin"></span>
                <span v-else>🔍</span>
              </span>
              <input 
                ref="mobileSearchInput"
                v-model="searchQuery" 
                @input="debounceSearchProducts"
                type="text" 
                placeholder="Search vegetables & fruits..." 
                class="w-full pl-10 pr-9 py-2 sm:py-2.5 text-xs sm:text-sm bg-slate-50 focus:bg-white border border-slate-200 focus:border-emerald-500 rounded-2xl focus:outline-hidden focus:ring-2 focus:ring-emerald-200 transition-all placeholder-slate-400 font-medium"
              />
              <button 
                v-if="searchQuery" 
                type="button"
                @click="clearProductSearch" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-xs text-slate-400 hover:text-slate-600 font-bold cursor-pointer"
                title="Clear Search"
              >
                ✕
              </button>
            </div>
          </div>

          <!-- Quick Filter Pills (Fresh Today / Best Deals / Under ₹50) -->
          <div class="flex items-center gap-1.5 flex-wrap pt-2.5 mt-2.5 border-t border-slate-100">
            <button 
              v-for="qf in [
                { id: 'all', label: '✨ All Items' },
                { id: 'fresh', label: '🌱 Fresh Today' },
                { id: 'deals', label: '🏷️ Best Deals' },
                { id: 'under50', label: '💰 Under ₹50' }
              ]"
              :key="qf.id"
              type="button"
              @click="quickFilter = qf.id"
              :class="quickFilter === qf.id ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-50 hover:bg-emerald-50 text-slate-700 border-slate-200'"
              class="text-[11px] font-extrabold px-3 py-1.5 rounded-xl border cursor-pointer transition-all active:scale-95"
            >
              {{ qf.label }}
            </button>
          </div>
        </div>

        <!-- PRODUCT CARDS WITH REAL MULTI-WEIGHT OPTIONS (500g, 1kg) -->
        <section class="mb-10">
          <!-- Shimmer Skeleton Loader when initially loading with no cached products -->
          <div v-if="isProductSearching && products.length === 0" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-2.5 sm:gap-4">
            <div v-for="n in 10" :key="'skel-' + n" class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 overflow-hidden p-2.5 sm:p-4 space-y-3">
              <div class="w-full aspect-square rounded-2xl bfm-skeleton"></div>
              <div class="h-3.5 w-3/4 rounded-lg bfm-skeleton"></div>
              <div class="h-3 w-1/2 rounded-lg bfm-skeleton"></div>
              <div class="flex items-center justify-between pt-2">
                <div class="h-5 w-12 rounded-lg bfm-skeleton"></div>
                <div class="h-7 w-16 rounded-xl bfm-skeleton"></div>
              </div>
            </div>
          </div>

          <div v-else-if="filteredProducts.length === 0" class="bg-white rounded-3xl p-8 sm:p-10 text-center border border-slate-200 shadow-2xs">
            <div class="text-5xl mb-2">🥗</div>
            <h3 class="text-base font-bold text-slate-700">
              {{ searchQuery ? `No items found matching "${searchQuery}"` : 'No items available in this category' }}
            </h3>
            <p class="text-xs text-slate-500 mt-1 mb-4">
              {{ searchQuery ? 'Please check other fresh categories or clear search.' : 'Please check other categories or browse all fresh items.' }}
            </p>
            <button @click="resetFilters" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 cursor-pointer transition-all active:scale-95 shadow-xs">
              View All Products
            </button>
          </div>

          <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-2.5 sm:gap-4">
            <div 
              v-for="(item, pIdx) in filteredProducts" 
              :key="item.id + '-' + selectedCategory + '-' + quickFilter" 
              :style="{ animationDelay: Math.min(pIdx, 8) * 35 + 'ms' }"
              class="bfm-card-enter bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 overflow-hidden hover:shadow-xl hover:-translate-y-0.5 hover:border-emerald-200 transition-all duration-300 flex flex-col justify-between relative group"
            >
              <!-- Card Image & Badges -->
              <div class="relative bg-slate-100 overflow-hidden aspect-square flex items-center justify-center">
                <!-- Clean Top-Left Badges Stack (Zero overlap / collision on mobile) -->
                <div class="absolute top-1.5 sm:top-2 left-1.5 sm:left-2 z-10 flex flex-col items-start gap-1 pointer-events-none">
                  <span v-if="item.discount" class="bg-amber-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-md shadow-xs">
                    {{ item.discount }}% OFF
                  </span>
                  <span v-if="item.is_fresh_today" class="bg-emerald-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded-md shadow-xs flex items-center gap-0.5">
                    🌱 Fresh
                  </span>
                </div>

                <!-- Desktop-only Gundavadi tag on top-right (Hidden on small mobile cards to prevent collision) -->
                <div class="hidden sm:block absolute top-2 right-2 z-10 pointer-events-none">
                  <span class="bg-slate-900/75 backdrop-blur-xs text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md flex items-center gap-1">
                    📍 Gundavadi
                  </span>
                </div>

                <div v-if="!item.in_stock" class="absolute inset-0 bg-white/85 backdrop-blur-2xs z-20 flex items-center justify-center p-2 text-center">
                  <span class="bg-slate-800 text-white text-xs font-black px-3 py-1.5 rounded-xl shadow-md">
                    Out of Stock (માલ ખલાસ)
                  </span>
                </div>

                <img 
                  :src="item.image || getFallbackImage(item.name)" 
                  :alt="item.name"
                  class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                  loading="lazy"
                />
              </div>

              <!-- Product Details & Unit Selection -->
              <div class="p-2.5 sm:p-4 flex-1 flex flex-col justify-between">
                <div>
                  <h3 class="font-extrabold text-xs sm:text-sm text-slate-800 leading-snug line-clamp-2" :title="item.name">
                    {{ item.name }}
                  </h3>
                  <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                    <span class="text-[10px] font-bold text-emerald-700">
                      {{ item.category_name }}
                    </span>
                    <span class="text-[9px] font-semibold text-slate-400 sm:hidden">• Gundavadi</span>
                  </div>

                  <!-- MULTI-UNIT WEIGHT PILLS (500g, 1kg etc.) -->
                  <div class="mt-2.5">
                    <span class="text-[10px] text-slate-400 font-bold block mb-1">Select Weight:</span>
                    <div class="flex flex-wrap gap-1">
                      <button 
                        v-for="(unitOpt, uIdx) in getProductUnitOptions(item)" 
                        :key="uIdx"
                        @click="selectProductUnit(item.id, unitOpt)"
                        :class="getSelectedUnit(item).unit === unitOpt.unit ? 'bg-emerald-600 text-white border-emerald-600 shadow-2xs font-black scale-102' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200 font-bold'"
                        class="text-[10px] sm:text-xs px-2.5 py-1 rounded-lg border transition-all cursor-pointer active:scale-95"
                      >
                        {{ unitOpt.unit }}
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Price & Add to Cart Controls -->
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-1">
                  <div>
                    <div class="flex items-baseline gap-1">
                      <span class="font-black text-base sm:text-lg text-slate-900">
                        ₹{{ getSelectedUnitPrice(item) }}
                      </span>
                      <span v-if="getSelectedUnitOriginalPrice(item)" class="text-[10px] sm:text-xs text-slate-400 line-through">
                        ₹{{ getSelectedUnitOriginalPrice(item) }}
                      </span>
                    </div>
                    <span class="text-[9px] text-slate-400 block font-medium">per {{ getSelectedUnit(item).unit }}</span>
                  </div>

                  <div v-if="item.in_stock">
                    <div v-if="getCartItemQty(item.id, getSelectedUnit(item).unit) > 0" class="flex items-center bg-emerald-600 text-white rounded-xl overflow-hidden shadow-md shadow-emerald-200">
                      <button 
                        @click="decreaseSpecificCart(item.id, getSelectedUnit(item).unit)" 
                        class="px-2 py-1 text-sm font-black hover:bg-emerald-700 active:scale-90 transition-all cursor-pointer"
                        title="Decrease"
                      >
                        −
                      </button>
                      <input 
                        type="number" 
                        :value="getCartItemQty(item.id, getSelectedUnit(item).unit)" 
                        @change="setCartItemQty(item.id, getSelectedUnit(item).unit, $event.target.value)"
                        class="w-9 text-center bg-emerald-700 text-white font-black text-xs py-1 outline-hidden [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                        min="1"
                        max="99"
                        title="Type exact quantity (e.g. 5) and press Enter"
                      />
                      <button 
                        @click="handleAddToCart(item, $event)" 
                        class="px-2 py-1 text-sm font-black hover:bg-emerald-700 active:scale-90 transition-all cursor-pointer"
                        title="Increase"
                      >
                        +
                      </button>
                    </div>

                    <button 
                      v-else 
                      @click="handleAddToCart(item, $event)" 
                      class="bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-400 font-black text-xs px-3 py-1.5 rounded-xl transition-all duration-200 active:scale-95 shadow-2xs hover:shadow-md hover:shadow-emerald-200 cursor-pointer flex items-center gap-1"
                    >
                      <span>ADD</span>
                      <span class="text-sm leading-none">+</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- TRUST SECTION -->
        <section class="bg-linear-to-b from-white to-emerald-50/50 rounded-3xl p-5 sm:p-8 border border-slate-200 shadow-2xs mb-8 space-y-6">
          <div class="text-center max-w-md mx-auto">
            <span class="text-emerald-700 font-extrabold text-xs uppercase tracking-widest">Our Promise</span>
            <h3 class="font-black text-lg sm:text-2xl text-slate-800 mt-1">Why Balaji Fresh Mart? (અમારો સંકલ્પ)</h3>
          </div>

          <!-- 3-Step Farm-to-Home Journey -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-3 bg-slate-50/90 p-3 rounded-xl border border-slate-100">
              <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black text-sm flex items-center justify-center shrink-0">1</span>
              <div class="min-w-0">
                <p class="font-extrabold text-xs text-slate-900">5:00 PM Mandi Pick</p>
                <p class="text-[10px] text-slate-500">Handpicked at Gundavadi Market</p>
              </div>
            </div>
            <div class="flex items-center gap-3 bg-slate-50/90 p-3 rounded-xl border border-slate-100">
              <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-black text-sm flex items-center justify-center shrink-0">2</span>
              <div class="min-w-0">
                <p class="font-extrabold text-xs text-slate-900">Cleaned &amp; Graded</p>
                <p class="text-[10px] text-slate-500">Exact weight &amp; quality check</p>
              </div>
            </div>
            <div class="flex items-center gap-3 bg-slate-50/90 p-3 rounded-xl border border-slate-100">
              <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black text-sm flex items-center justify-center shrink-0">3</span>
              <div class="min-w-0">
                <p class="font-extrabold text-xs text-slate-900">Doorstep Slot Delivery</p>
                <p class="text-[10px] text-slate-500">Morning or Evening fresh drop</p>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-100 text-center shadow-2xs">
              <span class="text-3xl block mb-1">🌾</span>
              <p class="font-extrabold text-xs text-slate-800">100% Farm Fresh</p>
              <p class="text-[10px] text-slate-500 mt-0.5">ગુંદાવડી માર્કેટથી તાજું</p>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-100 text-center shadow-2xs">
              <span class="text-3xl block mb-1">⚡</span>
              <p class="font-extrabold text-xs text-slate-800">Morning & Night Slots</p>
              <p class="text-[10px] text-slate-500 mt-0.5">નિયમિત સમયસર ડિલિવરી</p>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-100 text-center shadow-2xs">
              <span class="text-3xl block mb-1">🧼</span>
              <p class="font-extrabold text-xs text-slate-800">Cleaned & Graded</p>
              <p class="text-[10px] text-slate-500 mt-0.5">સાફ અને યોગ્ય વજન</p>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-slate-100 text-center shadow-2xs">
              <span class="text-3xl block mb-1">🛵</span>
              <p class="font-extrabold text-xs text-slate-800">Direct Home Delivery</p>
              <p class="text-[10px] text-slate-500 mt-0.5">તમારા ઘર સુધી પહોંચ</p>
            </div>
          </div>
        </section>
        </div>

        <!-- ============================================================== -->
        <!-- VIEW 2: DEDICATED FULL-PAGE MY ORDERS & LIVE TRACKING          -->
        <!-- ============================================================== -->
        <div v-else-if="customerView === 'my_orders'" class="space-y-5 animate-in fade-in duration-150">
          
          <!-- Top Navigation / Back Bar -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 sm:p-5 rounded-3xl border border-slate-200 shadow-2xs">
            <button 
              @click="goToShop" 
              class="flex items-center gap-2 text-emerald-800 hover:text-emerald-950 font-extrabold text-xs sm:text-sm bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-2xl cursor-pointer transition-all self-start"
            >
              <span>←</span>
              <span>Back to Fresh Vegetables & Fruits (શાકભાજી ખરીદો)</span>
            </button>

            <div v-if="currentUser" class="flex items-center gap-2 self-start sm:self-auto">
              <span class="text-xs text-slate-500">Logged in as:</span>
              <span class="bg-slate-100 text-slate-800 font-bold text-xs px-2.5 py-1 rounded-xl border border-slate-200">
                👤 {{ currentUser.name }} ({{ currentUser.phone }})
              </span>
            </div>
          </div>

          <!-- Hero Orders Banner & Stats -->
          <div class="bg-linear-to-r from-emerald-900 via-emerald-800 to-green-900 text-white rounded-3xl p-5 sm:p-7 shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="text-2xl sm:text-3xl">📦</span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">My Orders & Live Tracking</h1>
              </div>
              <p class="text-xs sm:text-sm text-emerald-100">
                Direct from Gundavadi Main Market Hub, Rajkot • Handpicked by Chandreshbhai (ટામેટા વાળા)
              </p>
            </div>

            <!-- Stats Counters (Interactive Filters) -->
            <div class="grid grid-cols-3 gap-2 w-full md:w-auto">
              <div 
                @click="customerOrdersStatusFilter = 'all'"
                class="bg-white/10 hover:bg-white/20 active:scale-95 transition-all cursor-pointer px-3 py-2 rounded-2xl text-center border border-white/15 select-none"
                :class="customerOrdersStatusFilter === 'all' ? 'ring-2 ring-emerald-300 bg-white/25 shadow-sm' : ''"
              >
                <span class="text-lg sm:text-xl font-black block">{{ customerOrders.length }}</span>
                <span class="text-[10px] text-emerald-200 font-bold uppercase tracking-wider">Total</span>
              </div>
              <div 
                @click="customerOrdersStatusFilter = 'active'"
                class="bg-emerald-500/20 hover:bg-emerald-500/30 active:scale-95 transition-all cursor-pointer px-3 py-2 rounded-2xl text-center border border-emerald-400/20 select-none"
                :class="customerOrdersStatusFilter === 'active' ? 'ring-2 ring-amber-300 bg-emerald-500/35 shadow-sm' : ''"
              >
                <span class="text-lg sm:text-xl font-black block text-amber-300">
                  {{ customerOrders.filter(o => o.status === 'Pending' || o.status === 'Packed' || o.status === 'Out for Delivery').length }}
                </span>
                <span class="text-[10px] text-emerald-200 font-bold uppercase tracking-wider">Active</span>
              </div>
              <div 
                @click="customerOrdersStatusFilter = 'delivered'"
                class="bg-white/10 hover:bg-white/20 active:scale-95 transition-all cursor-pointer px-3 py-2 rounded-2xl text-center border border-white/15 select-none"
                :class="customerOrdersStatusFilter === 'delivered' ? 'ring-2 ring-green-300 bg-white/25 shadow-sm' : ''"
              >
                <span class="text-lg sm:text-xl font-black block text-green-300">
                  {{ customerOrders.filter(o => o.status === 'Delivered').length }}
                </span>
                <span class="text-[10px] text-emerald-200 font-bold uppercase tracking-wider">Delivered</span>
              </div>
            </div>
          </div>

          <!-- IF NOT LOGGED IN: INLINE MOBILE LOGIN CARD -->
          <div v-if="!currentUser" class="max-w-md mx-auto my-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl text-center space-y-4">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-700 rounded-3xl flex items-center justify-center text-3xl mx-auto shadow-xs">
              📦
            </div>
            <div>
              <h2 class="text-lg sm:text-xl font-black text-slate-800">Sign In to View Your Orders</h2>
              <p class="text-xs text-slate-500 mt-1">
                Enter your 10-digit mobile number to access past delivery receipts, delivery times, and status.
              </p>
            </div>
            <button 
              @click="openAuthModal()" 
              class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span>📱 Sign In with Mobile Number ➔</span>
            </button>
          </div>

          <!-- IF LOGGED IN: FILTER BAR & ORDERS LIST -->
          <div v-else class="space-y-4">
            
            <!-- Filters & Search Toolbar (Responsive Segmented Control) -->
            <div class="bg-white p-3 sm:p-4 rounded-3xl border border-slate-200 shadow-2xs space-y-2.5">
              
              <!-- 4-Column Balanced Segmented Control (Never Cut Off on Mobile) -->
              <div class="grid grid-cols-4 gap-1 p-1 bg-slate-100/90 rounded-2xl select-none">
                <button 
                  @click="customerOrdersStatusFilter = 'all'"
                  :class="customerOrdersStatusFilter === 'all' ? 'bg-emerald-600 text-white font-black shadow-xs' : 'text-slate-600 hover:text-slate-900 font-bold'"
                  class="py-2 px-1 rounded-xl text-[11px] sm:text-xs text-center transition-all cursor-pointer flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-1"
                >
                  <span class="truncate">All</span>
                  <span class="text-[10px] opacity-90">({{ customerOrders.length }})</span>
                </button>

                <button 
                  @click="customerOrdersStatusFilter = 'active'"
                  :class="customerOrdersStatusFilter === 'active' ? 'bg-amber-600 text-white font-black shadow-xs' : 'text-slate-600 hover:text-slate-900 font-bold'"
                  class="py-2 px-1 rounded-xl text-[11px] sm:text-xs text-center transition-all cursor-pointer flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-1"
                >
                  <span class="truncate">Active</span>
                  <span class="text-[10px] opacity-90">({{ customerOrders.filter(o => o.status === 'Pending' || o.status === 'Packed' || o.status === 'Out for Delivery').length }})</span>
                </button>

                <button 
                  @click="customerOrdersStatusFilter = 'delivered'"
                  :class="customerOrdersStatusFilter === 'delivered' ? 'bg-emerald-700 text-white font-black shadow-xs' : 'text-slate-600 hover:text-slate-900 font-bold'"
                  class="py-2 px-1 rounded-xl text-[11px] sm:text-xs text-center transition-all cursor-pointer flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-1"
                >
                  <span class="truncate">Delivered</span>
                  <span class="text-[10px] opacity-90">({{ customerOrders.filter(o => o.status === 'Delivered').length }})</span>
                </button>

                <button 
                  @click="customerOrdersStatusFilter = 'cancelled'"
                  :class="customerOrdersStatusFilter === 'cancelled' ? 'bg-rose-600 text-white font-black shadow-xs' : 'text-slate-600 hover:text-slate-900 font-bold'"
                  class="py-2 px-1 rounded-xl text-[11px] sm:text-xs text-center transition-all cursor-pointer flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-1"
                >
                  <span class="truncate">Cancelled</span>
                  <span class="text-[10px] opacity-90">({{ customerOrders.filter(o => o.status === 'Cancelled').length }})</span>
                </button>
              </div>

              <!-- Search Bar + Date Filter -->
              <div class="flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                    🔍
                  </span>
                  <input 
                    v-model="customerOrdersSearch" 
                    type="text" 
                    placeholder="Search code, item, address..." 
                    class="w-full pl-8 pr-8 py-2 text-xs border border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 rounded-xl outline-hidden font-medium"
                  />
                  <button 
                    v-if="customerOrdersSearch" 
                    @click="customerOrdersSearch = ''" 
                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 text-xs cursor-pointer"
                  >
                    ✕
                  </button>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                  <select 
                    v-model="customerOrdersDateFilter"
                    class="px-3 py-2 text-xs border border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 rounded-xl outline-hidden font-bold text-slate-700 cursor-pointer"
                  >
                    <option value="all">📅 All Dates</option>
                    <option value="today">📅 Today</option>
                    <option value="week">📅 Last 7 Days</option>
                    <option value="month">📅 This Month</option>
                    <option value="custom">📅 Pick Date</option>
                  </select>

                  <input 
                    v-if="customerOrdersDateFilter === 'custom'"
                    v-model="customerOrdersCustomDate"
                    type="date"
                    class="px-2.5 py-1.5 text-xs border border-emerald-300 bg-white focus:border-emerald-500 rounded-xl outline-hidden font-bold text-slate-800"
                  />
                </div>
              </div>
            </div>

            <!-- Orders Cards Grid / List (Collapsed by Default, Click to Open Details) -->
            <div v-if="filteredCustomerOrders.length > 0" class="space-y-3">
              <div 
                v-for="order in filteredCustomerOrders" 
                :key="order.id" 
                class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden"
              >
                <!-- Compact Order Summary Header (Click to Open/Close Details) -->
                <div 
                  @click="toggleCustomerOrderDetails(order.id)"
                  class="p-4 sm:p-5 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 cursor-pointer select-none hover:bg-slate-100/70 transition-colors"
                  :class="isCustomerOrderExpanded(order.id) ? 'border-b border-slate-100' : ''"
                >
                  <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                      <span class="text-sm sm:text-base font-black text-slate-900">#{{ order.order_code }}</span>
                      <span class="text-xs text-slate-500">• {{ formatDate(order.created_at) }}</span>
                      <span :class="getOrderStatusClass(order.status)" class="text-[10px] sm:text-xs font-black px-2.5 py-0.5 rounded-xl uppercase tracking-wider shadow-2xs">
                        {{ order.status }}
                      </span>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap text-xs">
                      <span class="font-bold text-emerald-800 bg-emerald-100/70 border border-emerald-300 px-2 py-0.5 rounded-lg">
                        ⏰ {{ order.slot }}
                      </span>
                      <span class="font-extrabold text-slate-700">
                        🧺 {{ getOrderItems(order).length }} items • <span class="text-emerald-700 font-black">₹{{ order.total_amount }}</span>
                      </span>
                    </div>
                  </div>

                  <div class="flex items-center gap-2 self-start sm:self-auto flex-wrap" @click.stop>
                    <!-- Quick Edit Button (If Before Slot Cutoff) -->
                    <button 
                      v-if="order.status === 'Pending' && !isOrderCutoffPassed(order)"
                      @click="startEditingOrder(order)" 
                      class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 active:scale-95 text-xs font-bold px-2.5 py-1.5 rounded-xl shadow-2xs transition-all cursor-pointer flex items-center gap-1"
                      title="Edit items, quantities or delivery address"
                    >
                      <span>✏️</span>
                      <span class="hidden sm:inline">Edit</span>
                    </button>
                    <!-- Quick Cancel Button (If Before Slot Cutoff) -->
                    <button 
                      v-if="order.status === 'Pending' && !isOrderCutoffPassed(order)"
                      @click="cancelCustomerOrder(order)" 
                      class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 active:scale-95 text-xs font-bold px-2.5 py-1.5 rounded-xl shadow-2xs transition-all cursor-pointer flex items-center gap-1"
                      title="Cancel this order"
                    >
                      <span>✕</span>
                      <span class="hidden sm:inline">Cancel</span>
                    </button>
                    <button 
                      @click="reorderItems(order)" 
                      class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1"
                      title="Reorder these vegetables again"
                    >
                      <span>🔄</span>
                      <span>Reorder</span>
                    </button>
                    <button 
                      @click="toggleCustomerOrderDetails(order.id)"
                      class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-extrabold px-3 py-1.5 rounded-xl shadow-2xs cursor-pointer flex items-center gap-1 transition-all"
                    >
                      <span>{{ isCustomerOrderExpanded(order.id) ? 'Hide Details ▲' : 'View Details ▾' }}</span>
                    </button>
                  </div>
                </div>

                <!-- Order Card Body: Address + Items Table + Financials (Closed by Default) -->
                <div v-if="isCustomerOrderExpanded(order.id)" class="p-4 sm:p-6 space-y-4 bfm-accordion-enter-active">
                  
                  <!-- Visual 4-Step Delivery Progress Timeline -->
                  <div v-if="order.status !== 'Cancelled'" class="bg-emerald-50/60 border border-emerald-200/80 p-3.5 rounded-2xl">
                    <div class="grid grid-cols-4 gap-1 text-center text-[10px] sm:text-xs font-bold relative">
                      <div 
                        v-for="(stepLabel, sIdx) in ['Pending', 'Packed', 'Out for Delivery', 'Delivered']" 
                        :key="stepLabel"
                        class="flex flex-col items-center gap-1"
                      >
                        <div 
                          :class="(['Pending', 'Packed', 'Out for Delivery', 'Delivered'].indexOf(order.status) >= sIdx) 
                            ? (order.status === stepLabel && order.status !== 'Delivered' ? 'bg-emerald-600 text-white ring-4 ring-emerald-200 animate-pulse' : 'bg-emerald-600 text-white') 
                            : 'bg-slate-200 text-slate-500'"
                          class="w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-[11px] font-black transition-all"
                        >
                          {{ ['Pending', 'Packed', 'Out for Delivery', 'Delivered'].indexOf(order.status) > sIdx || order.status === 'Delivered' ? '✓' : (sIdx + 1) }}
                        </div>
                        <span :class="['Pending', 'Packed', 'Out for Delivery', 'Delivered'].indexOf(order.status) >= sIdx ? 'text-emerald-900 font-extrabold' : 'text-slate-400'" class="leading-tight">
                          {{ stepLabel === 'Out for Delivery' ? 'On Way' : stepLabel }}
                        </span>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Delivery Destination & Gundavadi Route -->
                  <div class="bg-slate-50 p-3 sm:p-4 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="space-y-1">
                      <span class="text-[11px] font-black text-slate-800 flex items-center gap-1">
                        <span>📍</span> Delivery Address (સ્થળ):
                      </span>
                      <p class="text-xs text-slate-700 font-medium leading-relaxed">{{ order.address }}</p>
                      <div v-if="order.latitude && order.longitude" class="text-[11px] text-emerald-800 font-bold flex items-center gap-1">
                        <span>🎯 Calculated Distance:</span>
                        <span class="text-emerald-700 font-black">{{ getDistanceFromHub(order.latitude, order.longitude) }} km</span>
                        <span class="text-slate-400 font-normal">from Gundavadi Hub</span>
                      </div>
                    </div>

                    <a 
                      v-if="order.latitude && order.longitude"
                      :href="'https://www.google.com/maps?q=' + order.latitude + ',' + order.longitude"
                      target="_blank"
                      class="text-xs font-bold text-blue-600 hover:underline bg-white px-3 py-1.5 rounded-xl border border-slate-200 shrink-0 self-start sm:self-auto inline-flex items-center gap-1"
                    >
                      <span>🗺️ View on Map</span>
                    </a>
                  </div>

                  <!-- Items in Basket -->
                  <div>
                    <span class="text-xs font-black text-slate-800 block mb-2">Vegetables & Fruits in this Order:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                      <div 
                        v-for="item in getOrderItems(order)" 
                        :key="item.id" 
                        class="flex items-center gap-2.5 bg-slate-50/60 p-2.5 rounded-2xl border border-slate-200"
                      >
                        <img 
                          :src="item.image || getFallbackImage(item.name)" 
                          :alt="item.name" 
                          class="w-10 h-10 object-cover rounded-xl border border-slate-200 shrink-0"
                        />
                        <div class="flex-1 min-w-0">
                          <span class="text-xs font-bold text-slate-800 block truncate">{{ item.name }}</span>
                          <span class="text-[10px] text-slate-500 block">{{ item.unit || '1 unit' }} • ₹{{ item.price }}</span>
                        </div>
                        <div class="text-right shrink-0">
                          <span class="text-xs font-black text-emerald-700 block">x{{ item.qty }}</span>
                          <span class="text-[10px] text-slate-500 font-bold">₹{{ item.price * item.qty }}</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Financial Summary Bar -->
                  <div class="bg-emerald-50/60 p-3 sm:p-4 rounded-2xl border border-emerald-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-4 text-xs">
                      <div>
                        <span class="text-slate-500 block text-[10px]">Items Subtotal:</span>
                        <span class="font-extrabold text-slate-800 text-sm">₹{{ order.subtotal }}</span>
                      </div>
                      <div class="border-l border-emerald-200 pl-4">
                        <span class="text-slate-500 block text-[10px]">Delivery Charge:</span>
                        <span class="font-extrabold text-emerald-700 text-sm">
                          {{ Number(order.delivery_fee) === 0 ? 'FREE' : '₹' + order.delivery_fee }}
                        </span>
                      </div>
                      <div class="border-l border-emerald-200 pl-4">
                        <span class="text-slate-500 block text-[10px]">Payment Method:</span>
                        <span class="font-bold text-slate-800 text-xs">{{ order.payment_method }}</span>
                      </div>
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-emerald-200/60">
                      <span class="text-xs font-bold text-slate-600">Grand Total:</span>
                      <span class="text-base sm:text-lg font-black text-emerald-800">₹{{ order.total_amount }}</span>
                    </div>
                  </div>

                  <!-- Customer Self-Service Actions Strip: Before / After Slot Cutoff Closing Time -->
                  <div v-if="order.status === 'Pending'" class="pt-1">
                    <!-- CASE 1: Before Slot Cutoff -> Full Self-Service Edit & Cancel Allowed -->
                    <div 
                      v-if="!isOrderCutoffPassed(order)" 
                      class="bg-linear-to-r from-emerald-50 via-green-50 to-emerald-50/50 border border-emerald-200/90 p-3 sm:p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs"
                    >
                      <div class="flex items-start gap-2.5 text-xs text-emerald-950 font-bold min-w-0">
                        <span class="text-xl shrink-0">⏳</span>
                        <div>
                          <div class="font-black text-emerald-900 text-xs sm:text-sm">
                            Slot Cutoff Not Passed (સમય બાકી છે) • Edit or Cancel Available
                          </div>
                          <p class="text-[11px] text-emerald-700 font-medium leading-relaxed mt-0.5">
                            You can modify item quantities, add fresh vegetables, update your delivery address, or cancel this order before the slot closes.
                          </p>
                        </div>
                      </div>

                      <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                        <button 
                          @click="startEditingOrder(order)" 
                          class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1.5"
                        >
                          <span>✏️</span>
                          <span>Edit Order (સુધારો)</span>
                        </button>
                        <button 
                          @click="cancelCustomerOrder(order)" 
                          class="bg-white hover:bg-rose-50 text-rose-600 hover:text-rose-700 border border-rose-200 active:scale-95 text-xs font-bold px-3 py-2 rounded-xl shadow-2xs transition-all cursor-pointer flex items-center gap-1"
                        >
                          <span>✕</span>
                          <span>Cancel Order (રદ કરો)</span>
                        </button>
                      </div>
                    </div>

                    <!-- CASE 2: After Slot Cutoff -> Locked Out, Contact Chandreshbhai Notice Strip -->
                    <div 
                      v-else 
                      class="bg-linear-to-r from-amber-50 via-orange-50/50 to-amber-50 border-2 border-amber-300 p-3.5 sm:p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs"
                    >
                      <div class="flex items-start gap-2.5 text-xs text-amber-950 min-w-0">
                        <span class="text-xl shrink-0">🔒</span>
                        <div>
                          <div class="font-black text-amber-900 text-xs sm:text-sm flex items-center gap-1.5">
                            <span>Cutoff Closing Time Passed (સમય પૂર્ણ થયો છે)</span>
                            <span class="text-[10px] bg-amber-200/80 text-amber-900 px-2 py-0.2 rounded-md font-extrabold uppercase">Order Locked</span>
                          </div>
                          <p class="text-[11px] text-amber-800 font-medium leading-relaxed mt-0.5">
                            This delivery slot has closed. Orders are being packed at Gundavadi Hub. For urgent changes or cancellations, please contact Chandreshbhai:
                          </p>
                        </div>
                      </div>

                      <div class="flex items-center gap-2 self-start sm:self-auto shrink-0 flex-wrap">
                        <a 
                          :href="'tel:+91' + (storeSettings.support_phone || '9876543210')" 
                          class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition-all inline-flex items-center gap-1.5"
                        >
                          <span>📞</span>
                          <span>Call +91 {{ storeSettings.support_phone || '9876543210' }}</span>
                        </a>
                        <a 
                          :href="'https://wa.me/91' + (storeSettings.support_phone || '9876543210') + '?text=' + encodeURIComponent('Hello Chandreshbhai, regarding Order #' + order.order_code + ' (' + order.slot + '), please assist me with modification or cancellation.')" 
                          target="_blank"
                          class="bg-[#25D366] hover:bg-[#1ebd59] active:scale-95 text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition-all inline-flex items-center gap-1.5"
                        >
                          <span>💬 WhatsApp</span>
                        </a>
                      </div>
                    </div>
                  </div>

                  <!-- CASE 3: Cancelled Order Notification -->
                  <div v-else-if="order.status === 'Cancelled'" class="bg-rose-50 border border-rose-200 p-3 rounded-2xl text-xs text-rose-800 flex items-center gap-2">
                    <span class="text-base">❌</span>
                    <span>This order has been cancelled. No delivery will be made. Contact store if you need assistance.</span>
                  </div>

                </div>
              </div>
            </div>

            <!-- Empty Search State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-slate-200 p-6 space-y-3">
              <div class="text-4xl">🥦</div>
              <h3 class="text-base font-black text-slate-800">No orders match your filter</h3>
              <p class="text-xs text-slate-500 max-w-sm mx-auto">Try clearing your search keyword or switching between All, Active, and Delivered tabs.</p>
              <button 
                @click="customerOrdersSearch = ''; customerOrdersStatusFilter = 'all'; customerOrdersDateFilter = 'all'; customerOrdersCustomDate = ''" 
                class="bg-emerald-600 text-white font-bold text-xs px-4 py-2 rounded-xl cursor-pointer"
              >
                Reset Filters
              </button>
            </div>

          </div>

        </div>

        <!-- ============================================================== -->
        <!-- VIEW 3: DEDICATED FULL-PAGE CART SCREEN (RESPONSIVE)           -->
        <!-- ============================================================== -->
        <div v-else-if="customerView === 'cart'" class="space-y-6 animate-in fade-in duration-150">
          
          <!-- Top Navigation & Checkout Step Indicator -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 sm:p-5 rounded-3xl border border-slate-200 shadow-2xs">
            <button 
              @click="goToShop" 
              class="flex items-center gap-2 text-emerald-800 hover:text-emerald-950 font-extrabold text-xs sm:text-sm bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-2xl cursor-pointer transition-all self-start"
            >
              <span>←</span>
              <span>Back to Fresh Vegetables (શાકભાજી પસંદ કરો)</span>
            </button>

            <!-- Progress Steps (Blinkit / Zepto Style) -->
            <div class="flex items-center gap-2 text-xs font-bold self-start sm:self-auto">
              <div class="flex items-center gap-1.5 text-emerald-700 bg-emerald-50 px-3 py-1 rounded-xl border border-emerald-200">
                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-black">1</span>
                <span>My Basket (થેલી)</span>
              </div>
              <span class="text-slate-300">➔</span>
              <div class="flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-black">2</span>
                <span>Delivery & Address</span>
              </div>
              <span class="text-slate-300 hidden xs:inline">➔</span>
              <div class="hidden xs:flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-black">3</span>
                <span>Confirmed</span>
              </div>
            </div>
          </div>

          <!-- Cart Header Banner -->
          <div class="bg-linear-to-r from-emerald-900 via-emerald-800 to-green-900 text-white rounded-3xl p-5 sm:p-7 shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
              <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                <span class="text-2xl sm:text-3xl">🛍️</span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">My Fresh Basket (મારી શાકભાજીની થેલી)</h1>
                <span class="bg-amber-400 text-amber-950 text-[10px] font-black px-2 py-0.5 rounded-full">
                  GUNDAVADI HUB
                </span>
              </div>
              <p class="text-xs sm:text-sm text-emerald-100">
                {{ cartTotalCount }} fresh items • Handpicked by Chandreshbhai (ટામેટા વાળા) • Gundavadi Market, Rajkot
              </p>
            </div>

            <div v-if="cart.length > 0" class="flex items-center gap-2">
              <button 
                @click="clearFullCart" 
                class="px-3.5 py-2 text-xs font-bold text-rose-200 hover:text-white hover:bg-rose-600/80 border border-rose-300/40 hover:border-rose-600 rounded-2xl transition-all cursor-pointer flex items-center gap-1.5 shadow-2xs"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="3 6 5 6 21 6"></polyline>
                  <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
                <span>Clear Basket (થેલી ખાલી કરો)</span>
              </button>
            </div>
          </div>

          <!-- Cart Content: Empty State -->
          <div v-if="cart.length === 0" class="bg-white rounded-3xl p-8 sm:p-14 text-center border border-slate-200 shadow-2xs space-y-4 max-w-lg mx-auto">
            <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-4xl mx-auto shadow-inner">
              🛒
            </div>
            <div class="space-y-1">
              <h2 class="text-lg sm:text-xl font-black text-slate-900">Your Basket is Empty</h2>
              <p class="text-xs sm:text-sm text-slate-500">
                તમારી શાકભાજીની થેલી ખાલી છે. ગુંદાવડી માર્કેટમાંથી તાજા દેશી શાકભાજી પસંદ કરો!
              </p>
            </div>
            <button 
              @click="goToShop" 
              class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold text-xs sm:text-sm px-6 py-3 rounded-2xl shadow-md shadow-emerald-200 transition-all cursor-pointer"
            >
              <span>🥦 Browse Fresh Vegetables (શાકભાજી ખરીદો)</span>
            </button>
          </div>

          <!-- Cart Content: Items List + Order Summary Grid -->
          <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Items List -->
            <div class="lg:col-span-7 space-y-4">
              <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs divide-y divide-slate-100 overflow-hidden">
                <div class="p-4 sm:p-5 bg-slate-50/70 flex items-center justify-between">
                  <span class="text-xs sm:text-sm font-extrabold text-slate-800">
                    Selected Items ({{ cart.length }})
                  </span>
                  <span class="text-xs font-bold text-emerald-700">
                    Daily Fresh Harvest ✓
                  </span>
                </div>

                <div 
                  v-for="item in cart" 
                  :key="item.cartKey" 
                  class="p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors"
                >
                  <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                    <img 
                      :src="item.image || getFallbackImage(item.name)" 
                      :alt="item.name"
                      class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover shrink-0 border border-slate-200 bg-slate-50 shadow-2xs"
                    />
                    <div class="min-w-0">
                      <h3 class="font-extrabold text-sm sm:text-base text-slate-800 truncate">{{ item.name }}</h3>
                      <p class="text-xs text-slate-500 font-semibold mt-0.5">
                        ₹{{ item.price }} <span class="text-slate-400">/ {{ item.unit }}</span>
                      </p>
                      <p class="text-[11px] text-emerald-700 font-bold mt-1 sm:hidden">
                        Subtotal: ₹{{ item.price * item.qty }}
                      </p>
                    </div>
                  </div>

                  <div class="flex items-center gap-3 sm:gap-5 shrink-0">
                    <!-- Stepper -->
                    <div class="flex items-center bg-emerald-600 text-white rounded-xl overflow-hidden shadow-xs">
                      <button 
                        @click="decreaseCartByKey(item.cartKey)" 
                        class="px-2.5 sm:px-3 py-1 text-sm font-black hover:bg-emerald-700 active:scale-95 cursor-pointer"
                        title="Decrease"
                      >
                        −
                      </button>
                      <input 
                        type="number" 
                        :value="item.qty" 
                        @change="updateCartItemQty(item.cartKey, $event.target.value)"
                        class="w-10 sm:w-12 text-center bg-emerald-700 text-white font-black text-xs sm:text-sm py-1 outline-hidden [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                        min="1"
                        max="99"
                        title="Type exact quantity and press Enter"
                      />
                      <button 
                        @click="increaseCartByKey(item.cartKey)" 
                        class="px-2.5 sm:px-3 py-1 text-sm font-black hover:bg-emerald-700 active:scale-95 cursor-pointer"
                        title="Increase"
                      >
                        +
                      </button>
                    </div>

                    <!-- Price -->
                    <div class="hidden sm:block text-right min-w-[60px]">
                      <span class="font-black text-base text-slate-900 block">
                        ₹{{ item.price * item.qty }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Trust Badge -->
              <div class="bg-emerald-50/70 border border-emerald-200 rounded-3xl p-4 flex items-center gap-3.5">
                <span class="text-2xl sm:text-3xl shrink-0">🥦</span>
                <div class="text-xs">
                  <span class="font-extrabold text-emerald-950 block">Directly Handpicked by Chandreshbhai (ટામેટા વાળા)</span>
                  <span class="text-emerald-800">Fresh vegetables sourced every morning and evening at Gundavadi Market Hub, Rajkot. 100% Quality guarantee.</span>
                </div>
              </div>
            </div>

            <!-- Right Column: Order Summary & Checkout Action -->
            <div class="lg:col-span-5 space-y-4">
              <!-- Free Delivery Progress Card (Distance-Aware with Animated Shimmer) -->
              <template v-if="storeSettings.enable_free_delivery">
                <div v-if="cartTotalPrice < activeFreeDeliveryMinOrder" class="bg-white border border-emerald-200 p-4 rounded-3xl shadow-2xs space-y-2">
                  <div class="flex items-center justify-between text-xs font-black text-emerald-900">
                    <span class="flex items-center gap-1.5">🚚 Free Delivery Goal ({{ customerDistanceKm }} km)</span>
                    <span>₹{{ cartTotalPrice }} / ₹{{ activeFreeDeliveryMinOrder }}</span>
                  </div>
                  <div class="w-full bg-emerald-100 rounded-full h-2.5 overflow-hidden">
                    <div 
                      class="bg-emerald-600 h-2.5 rounded-full transition-all duration-500 bfm-progress-shimmer"
                      :style="{ width: Math.min(100, Math.round((cartTotalPrice / activeFreeDeliveryMinOrder) * 100)) + '%' }"
                    ></div>
                  </div>
                  <p class="text-xs text-emerald-800 font-semibold leading-tight">
                    Add items worth <strong>₹{{ Math.round(activeFreeDeliveryMinOrder - cartTotalPrice) }}</strong> more for <strong>FREE Delivery</strong> ({{ customerDistanceKm }} km from Gundavadi)!
                  </p>
                </div>
                <div v-else class="bg-linear-to-r from-emerald-50 via-green-50 to-emerald-50 border border-emerald-300 p-3.5 rounded-3xl text-xs font-black text-emerald-900 flex items-center gap-2 shadow-xs bfm-cart-pop">
                  <span class="text-lg">🎉</span>
                  <span>Congratulations! You unlocked FREE Delivery ({{ customerDistanceKm }} km)!</span>
                </div>
              </template>

              <!-- Bill Details Card -->
              <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs p-5 space-y-3.5">
                <h3 class="font-black text-slate-900 text-sm sm:text-base pb-2 border-b border-slate-100">
                  Bill Details (ઓર્ડર વિગત)
                </h3>

                <div class="space-y-2 text-xs text-slate-600">
                  <div class="flex justify-between items-center">
                    <span>Items Subtotal (કુલ રકમ)</span>
                    <span class="font-bold text-slate-800">₹{{ cartTotalPrice }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Delivery Charges (ડિલિવરી ચાર્જ)</span>
                    <span v-if="storeSettings.enable_free_delivery && cartTotalPrice >= activeFreeDeliveryMinOrder" class="text-emerald-600 font-bold">
                      FREE (મફત)
                    </span>
                    <span v-else class="text-slate-500 font-medium italic text-[11px]">
                      Calculated on Checkout page (છેલ્લા પેજ પર)
                    </span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Standard Packing & Bags</span>
                    <span class="text-emerald-600 font-bold">FREE (મફત)</span>
                  </div>
                  <div class="flex justify-between items-center text-base sm:text-lg font-black text-slate-900 pt-3 border-t border-slate-200">
                    <span>Subtotal (કુલ રકમ)</span>
                    <span class="text-emerald-700">₹{{ cartTotalPrice }}</span>
                  </div>
                </div>

                <!-- Checkout Button -->
                <button 
                  v-if="!storeSettings.is_store_closed || (storeSettings.store_closure_type === 'tomorrow_only' && availableDeliveryOptions.length > 0) || (storeSettings.allow_advance_orders && availableDeliveryOptions.length > 0)"
                  @click="goToCheckout" 
                  class="w-full bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white font-extrabold py-3.5 rounded-2xl shadow-md shadow-emerald-200 text-sm flex items-center justify-center gap-2 cursor-pointer transition-all"
                >
                  <span>{{ editingCustomerOrder ? `Proceed to Confirm Updates (#${editingCustomerOrder.order_code})` : 'Proceed to Checkout' }} • ₹{{ cartTotalPrice }} ➔</span>
                </button>
                <div v-else class="bg-rose-50 border border-rose-200 p-3.5 rounded-2xl text-center space-y-1">
                  <span class="text-rose-700 font-extrabold text-xs block">🛑 Store Temporarily Closed (દુકાન હાલ બંધ છે)</span>
                  <span class="text-xs text-slate-600 block">{{ storeSettings.store_closed_reason }}</span>
                  <span class="text-xs text-emerald-800 font-bold block">⏰ Orders Resume: {{ storeSettings.store_reopen_date }}</span>
                </div>

                <!-- Add More Button -->
                <button 
                  @click="goToShop" 
                  class="w-full bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold py-2.5 rounded-2xl border border-slate-200 text-xs flex items-center justify-center gap-1.5 cursor-pointer transition-all"
                >
                  <span>+ Add More Vegetables (વધુ શાકભાજી ઉમેરો)</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ============================================================== -->
        <!-- VIEW 4: DEDICATED FULL-PAGE CHECKOUT & DELIVERY (RESPONSIVE)   -->
        <!-- ============================================================== -->
        <div v-else-if="customerView === 'checkout'" class="space-y-6 animate-in fade-in duration-150">
          
          <!-- Top Navigation & Checkout Steps -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 sm:p-5 rounded-3xl border border-slate-200 shadow-2xs">
            <button 
              @click="goToCart" 
              class="flex items-center gap-2 text-emerald-800 hover:text-emerald-950 font-extrabold text-xs sm:text-sm bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-2xl cursor-pointer transition-all self-start"
            >
              <span>←</span>
              <span>Back to Basket (કાર્ટમાં પાછા જાઓ)</span>
            </button>

            <!-- Progress Steps -->
            <div class="flex items-center gap-2 text-xs font-bold self-start sm:self-auto">
              <div @click="goToCart" class="flex items-center gap-1.5 text-emerald-700 cursor-pointer">
                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-black">✓</span>
                <span class="underline decoration-dotted">My Basket</span>
              </div>
              <span class="text-slate-300">➔</span>
              <div class="flex items-center gap-1.5 text-emerald-700 bg-emerald-50 px-3 py-1 rounded-xl border border-emerald-200">
                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-black">2</span>
                <span>Delivery & Address</span>
              </div>
              <span class="text-slate-300 hidden xs:inline">➔</span>
              <div class="hidden xs:flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-black">3</span>
                <span>Confirmed</span>
              </div>
            </div>
          </div>

          <!-- Hero Banner -->
          <div class="bg-linear-to-r from-emerald-900 via-emerald-800 to-green-900 text-white rounded-3xl p-5 sm:p-7 shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
              <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                <span class="text-2xl sm:text-3xl">🛵</span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">Doorstep Delivery Details (ડિલિવરી સરનામું)</h1>
                <span class="bg-amber-400 text-amber-950 text-[10px] font-black px-2 py-0.5 rounded-full">
                  DIRECT ROUTE
                </span>
              </div>
              <p class="text-xs sm:text-sm text-emerald-100">
                Handpicked & packed by Chandreshbhai (ટામેટા વાળા) • Direct delivery from Gundavadi Main Hub, Rajkot
              </p>
            </div>
          </div>

          <!-- If Cart Empty Warning -->
          <div v-if="cart.length === 0" class="bg-white rounded-3xl p-8 text-center border border-slate-200 shadow-2xs space-y-4 max-w-lg mx-auto">
            <div class="text-4xl">🛒</div>
            <h2 class="text-base font-extrabold text-slate-800">Your basket is empty</h2>
            <p class="text-xs text-slate-500">Please add fresh vegetables to your basket before checkout.</p>
            <button @click="goToShop" class="bg-emerald-600 text-white font-bold text-xs px-5 py-2.5 rounded-2xl shadow-xs cursor-pointer">
              Browse Fresh Vegetables
            </button>
          </div>

          <!-- Checkout Form & Summary Grid -->
          <form v-else @submit.prevent="submitOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Map + Customer Details + Slots + Payment -->
            <div class="lg:col-span-7 space-y-5">
              
              <!-- SECTION 1: MAP & GPS -->
              <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                  <div class="flex items-center gap-2">
                    <span class="text-lg">🗺️</span>
                    <div>
                      <h3 class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-1.5">
                        <span>Pin Home Location (ગુંદાવડીથી રૂટ)</span>
                        <span class="text-rose-500 font-extrabold">*</span>
                      </h3>
                      <p class="text-[11px] text-slate-500">Drag marker or tap map to pin exact doorstep location (Required / ફરજિયાત છે)</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <button 
                      type="button" 
                      @click="openLocationModal" 
                      class="bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-extrabold px-3 py-1.5 rounded-xl transition-all flex items-center gap-1 cursor-pointer shrink-0"
                    >
                      <span>🏠</span>
                      <span>{{ savedAddresses.length > 0 ? 'Switch Address' : 'Saved Addresses' }}</span>
                    </button>
                    <button 
                      type="button" 
                      @click="detectLocationFree" 
                      :disabled="locationLoading"
                      class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer shrink-0"
                    >
                      <span v-if="locationLoading" class="inline-block w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                      <span>{{ locationLoading ? 'Detecting...' : '🎯 Auto Detect GPS' }}</span>
                    </button>
                  </div>
                </div>

                <!-- Leaflet Map Container -->
                <div class="relative rounded-2xl overflow-hidden border border-emerald-300 shadow-inner">
                  <div id="checkout-leaflet-map" class="w-full h-56 sm:h-64 z-0"></div>
                  <div class="absolute bottom-2 left-2 right-2 z-10 bg-white/90 backdrop-blur-xs px-2.5 py-1.5 rounded-xl text-[10px] sm:text-xs text-slate-700 flex items-center justify-between shadow-xs border border-slate-200/60 pointer-events-none">
                    <span class="flex items-center gap-1.5 font-bold text-emerald-800">
                      <span>🏪 Gundavadi Hub</span>
                      <span>➔</span>
                      <span>📍 Your Pin</span>
                    </span>
                    <span class="text-slate-500">Drag pin or click map to move</span>
                  </div>
                </div>

                <!-- Distance & Fee Strip -->
                <div class="bg-emerald-50 border border-emerald-200 p-2.5 rounded-2xl flex items-center justify-between text-xs text-emerald-950 font-bold">
                  <span class="flex items-center gap-1.5">
                    <span>🛵 Delivery Distance:</span>
                    <span class="text-emerald-700 font-black">{{ customerDistanceKm }} km</span>
                    <span class="text-slate-500 font-normal hidden sm:inline">from Gundavadi Market Hub</span>
                  </span>
                  <span class="bg-emerald-600 text-white px-2.5 py-1 rounded-xl text-xs font-extrabold shadow-2xs">
                    {{ computedDeliveryFee === 0 ? 'FREE DELIVERY' : 'Fee: ₹' + computedDeliveryFee }}
                  </span>
                </div>

                <div v-if="orderForm.latitude && orderForm.longitude" class="text-[11px] text-emerald-700 font-semibold flex items-center justify-between px-1">
                  <span>✓ Exact GPS: {{ String(orderForm.latitude).slice(0, 8) }}, {{ String(orderForm.longitude).slice(0, 8) }}</span>
                  <span class="text-emerald-700 font-bold bg-emerald-100 px-2 py-0.5 rounded-md">Location Pinned ✓</span>
                </div>
                <div v-else class="text-xs text-rose-700 bg-rose-50 border border-rose-300 p-2.5 rounded-2xl font-bold flex items-center gap-2">
                  <span class="text-base">📍</span>
                  <span>Map Location Required: Please drag the pin or click on the map to set your doorstep delivery location. (મેપ પર લોકેશન સિલેક્ટ કરવું જરૂરી છે)</span>
                </div>
              </div>

              <!-- SECTION 2: CUSTOMER CONTACT -->
              <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-2">
                  <span>👤</span> Contact Information (ગ્રાહકની વિગત)
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Customer Name (તમારું પૂરું નામ) *</label>
                    <input 
                      v-model="orderForm.name" 
                      type="text" 
                      required 
                      placeholder="e.g. Ramesh Patel" 
                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number (૧૦ અંકનો મોબાઈલ) *</label>
                    <input 
                      v-model="orderForm.phone" 
                      type="tel" 
                      required 
                      placeholder="10-digit mobile number" 
                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium"
                    />
                  </div>
                </div>
              </div>

              <!-- SECTION 3: STRUCTURED ADDRESS -->
              <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-2">
                  <span>🏠</span> Delivery Address (સ્થળનું ચોક્કસ સરનામું)
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                      Flat / House No. / Building (મકાન / ફ્લેટ નં.) <span class="text-rose-500 font-extrabold">*</span>
                    </label>
                    <input 
                      v-model="orderForm.houseFlat" 
                      @input="syncFullAddress"
                      type="text" 
                      required
                      placeholder="e.g. Flat 302, Gokul Heights" 
                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 bg-white rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1">
                      Landmark (ઓળખાણ - Optional)
                    </label>
                    <input 
                      v-model="orderForm.landmark" 
                      @input="syncFullAddress"
                      type="text" 
                      placeholder="e.g. Near Swaminarayan Temple (Optional)" 
                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 bg-white rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium"
                    />
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">
                    Society / Street / Road (સોસાયટી / શેરી / રોડ) <span class="text-rose-500 font-extrabold">*</span>
                  </label>
                  <input 
                    v-model="orderForm.streetRoad" 
                    @input="syncFullAddress"
                    type="text" 
                    required 
                    placeholder="e.g. Dhebar Road, Near Bhaktinagar Circle" 
                    class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 bg-white rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium"
                  />
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">
                    Final Delivery Address Preview (સંપૂર્ણ સરનામું) <span class="text-rose-500 font-extrabold">*</span>
                  </label>
                  <textarea 
                    v-model="orderForm.address" 
                    rows="2" 
                    required 
                    class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl bg-slate-50 text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden leading-tight font-medium"
                  ></textarea>
                </div>
              </div>

              <!-- SECTION 4: DELIVERY TIME SLOTS -->
              <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between flex-wrap gap-1">
                  <h3 class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-2">
                    <span>⏰</span> Delivery Time Slot (ડિલિવરી સમય) *
                  </h3>
                  <span v-if="!isTodayClosed" class="text-[10px] text-emerald-800 font-bold bg-emerald-100 px-2.5 py-0.5 rounded-full">
                    ⚡ Same-day till 6:30 PM
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                  <div 
                    v-for="s in availableDeliveryOptions" 
                    :key="s.value"
                    @click="orderForm.slot = s.value"
                    :class="orderForm.slot === s.value ? 'bg-emerald-50 border-emerald-500 text-emerald-950 ring-2 ring-emerald-400 font-extrabold shadow-2xs' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 font-medium'"
                    class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex items-center justify-between text-xs active:scale-98 select-none"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <span class="text-lg shrink-0">{{ s.isToday ? '⚡' : (s.isAdvance ? '📅' : '🌅') }}</span>
                      <div class="min-w-0">
                        <div class="font-extrabold text-slate-900 leading-tight truncate">
                          {{ s.label.split('•')[0] ? s.label.split('•')[0].trim() : s.label }}
                        </div>
                        <div class="text-[11px] text-emerald-800 font-bold leading-tight mt-0.5 truncate">
                          {{ s.label.split('•')[1] ? s.label.split('•')[1].trim() : '' }}
                        </div>
                      </div>
                    </div>
                    <div 
                      class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 border ml-2 transition-colors"
                      :class="orderForm.slot === s.value ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-slate-300 bg-white'"
                    >
                      <span v-if="orderForm.slot === s.value" class="text-[10px] font-black">✓</span>
                    </div>
                  </div>
                </div>

                <!-- Notices -->
                <p v-if="storeSettings.is_store_closed && storeSettings.store_closure_type === 'tomorrow_only'" class="text-xs text-amber-800 font-semibold flex items-center gap-1.5">
                  <span>📅</span> Notice: Tomorrow is closed (Market Holiday). Showing advance booking slots!
                </p>
                <p v-else-if="storeSettings.is_store_closed && storeSettings.store_closure_type === 'holiday_advance'" class="text-xs text-rose-800 font-semibold flex items-center gap-1.5">
                  <span>🏖️</span> Notice: Store reopening on {{ storeSettings.store_reopen_date }}. Advance booking active!
                </p>
                <p v-else-if="isTodayClosed" class="text-xs text-amber-800 font-semibold flex items-center gap-1.5">
                  <span>🌙</span> Today's orders closed at 6:30 PM. Booking for Tomorrow's fresh harvest!
                </p>
              </div>

              <!-- SECTION 5: PAYMENT METHOD -->
              <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3">
                <h3 class="text-xs sm:text-sm font-black text-slate-900 flex items-center gap-2">
                  <span>💳</span> Payment Method (ચૂકવણી પદ્ધતિ) *
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                  <div 
                    @click="orderForm.paymentMethod = 'Cash on Delivery'"
                    :class="orderForm.paymentMethod === 'Cash on Delivery' ? 'bg-emerald-50 border-emerald-500 text-emerald-950 ring-2 ring-emerald-400 font-extrabold shadow-2xs' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 font-medium'"
                    class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex items-center justify-between text-xs active:scale-98 select-none"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <span class="text-lg shrink-0">💵</span>
                      <div class="min-w-0">
                        <span class="block font-bold text-slate-900 truncate">Cash on Delivery (COD)</span>
                        <span class="text-[11px] text-slate-500 font-medium block truncate">Pay cash upon delivery</span>
                      </div>
                    </div>
                    <div 
                      class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 border ml-2 transition-colors"
                      :class="orderForm.paymentMethod === 'Cash on Delivery' ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-slate-300 bg-white'"
                    >
                      <span v-if="orderForm.paymentMethod === 'Cash on Delivery'" class="text-[10px] font-black">✓</span>
                    </div>
                  </div>

                  <div 
                    @click="orderForm.paymentMethod = 'UPI on Delivery'"
                    :class="orderForm.paymentMethod === 'UPI on Delivery' ? 'bg-emerald-50 border-emerald-500 text-emerald-950 ring-2 ring-emerald-400 font-extrabold shadow-2xs' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 font-medium'"
                    class="p-3 rounded-2xl border text-left transition-all cursor-pointer flex items-center justify-between text-xs active:scale-98 select-none"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <span class="text-lg shrink-0">📱</span>
                      <div class="min-w-0">
                        <span class="block font-bold text-slate-900 truncate">UPI on Delivery</span>
                        <span class="text-[11px] text-slate-500 font-medium block truncate">GPay / PhonePe / QR Code</span>
                      </div>
                    </div>
                    <div 
                      class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 border ml-2 transition-colors"
                      :class="orderForm.paymentMethod === 'UPI on Delivery' ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-slate-300 bg-white'"
                    >
                      <span v-if="orderForm.paymentMethod === 'UPI on Delivery'" class="text-[10px] font-black">✓</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Column: Order Preview & Confirm CTA -->
            <div class="lg:col-span-5 space-y-4">
              <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs p-5 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                  <h3 class="font-black text-slate-900 text-sm sm:text-base">
                    Order Summary (ઓર્ડર વિગત)
                  </h3>
                  <button type="button" @click="goToCart" class="text-xs text-emerald-700 hover:underline font-bold cursor-pointer">
                    Edit Basket
                  </button>
                </div>

                <!-- Compact Cart Items List -->
                <div class="space-y-2.5 max-h-56 overflow-y-auto divide-y divide-slate-100 pr-1">
                  <div 
                    v-for="item in cart" 
                    :key="item.cartKey" 
                    class="flex items-center justify-between gap-2.5 pt-2 first:pt-0"
                  >
                    <div class="flex items-center gap-2.5 min-w-0">
                      <img 
                        :src="item.image || getFallbackImage(item.name)" 
                        :alt="item.name"
                        class="w-10 h-10 rounded-xl object-cover shrink-0 border border-slate-200 bg-slate-50"
                      />
                      <div class="min-w-0">
                        <h4 class="font-extrabold text-xs text-slate-800 truncate">{{ item.name }}</h4>
                        <p class="text-[10px] text-slate-500 font-semibold">
                          {{ item.qty }} × ₹{{ item.price }} / {{ item.unit }}
                        </p>
                      </div>
                    </div>
                    <span class="font-black text-xs text-slate-900 shrink-0">
                      ₹{{ item.price * item.qty }}
                    </span>
                  </div>
                </div>

                <!-- Total Breakdown -->
                <div class="space-y-2 text-xs text-slate-600 pt-3 border-t border-slate-100">
                  <div class="flex justify-between items-center">
                    <span>Items Subtotal</span>
                    <span class="font-bold text-slate-800">₹{{ cartTotalPrice }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Delivery Fee ({{ customerDistanceKm }} km from Gundavadi)</span>
                    <span :class="computedDeliveryFee === 0 ? 'text-emerald-600 font-bold' : 'text-slate-800 font-bold'">
                      {{ computedDeliveryFee === 0 ? 'FREE' : '₹' + computedDeliveryFee }}
                    </span>
                  </div>
                  <div class="flex justify-between items-center text-base sm:text-lg font-black text-slate-900 pt-2 border-t border-slate-200">
                    <span>Grand Total (કુલ રકમ)</span>
                    <span class="text-emerald-700">₹{{ grandTotal }}</span>
                  </div>
                </div>

                <!-- Submit Button -->
                <button 
                  type="submit" 
                  :disabled="orderSubmitting"
                  class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white font-black rounded-2xl text-sm sm:text-base shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
                >
                  <span v-if="orderSubmitting" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                  <span>{{ editingCustomerOrder ? `Save Updates to Order #${editingCustomerOrder.order_code}` : 'Confirm Order (ઓર્ડર કન્ફર્મ કરો)' }} • ₹{{ grandTotal }} 🚀</span>
                </button>

                <!-- Location Missing Hint -->
                <p v-if="!orderForm.latitude || !orderForm.longitude" class="text-xs text-rose-600 font-bold text-center flex items-center justify-center gap-1">
                  <span>📍</span>
                  <span>Please pin delivery location on map above before confirming (મેપ પર લોકેશન જરૂરી છે)</span>
                </p>

                <!-- Reassurance -->
                <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200 text-center space-y-1">
                  <p class="text-[11px] font-bold text-slate-800">
                    🔒 100% Quality Guaranteed by Chandreshbhai (ટામેટા વાળા)
                  </p>
                  <p class="text-[10px] text-slate-500">
                    Verify fresh vegetables at doorstep, then pay via Cash or UPI!
                  </p>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- ============================================================== -->
        <!-- VIEW 5: DEDICATED FULL-PAGE ORDER CONFIRMED SCREEN (RESPONSIVE)-->
        <!-- ============================================================== -->
        <div v-else-if="customerView === 'order_confirmed'" class="space-y-6 animate-in fade-in duration-150">
          <div class="max-w-2xl mx-auto space-y-5">
            <!-- Big Celebration Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 text-center border border-emerald-200 shadow-lg space-y-4 relative overflow-hidden">
              <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-emerald-500 via-green-500 to-emerald-600"></div>

              <div class="w-20 h-20 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto shadow-inner ring-4 ring-emerald-50">
                <svg class="w-10 h-10 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <path class="bfm-check-path" d="M5 13l4 4L19 7" />
                </svg>
              </div>

              <div class="space-y-1">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-black px-3 py-1 rounded-full uppercase tracking-wider">
                  Order Successfully Placed
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
                  ઓર્ડર સફળતાપૂર્વક કન્ફર્મ થયો!
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                  Thank you for choosing Balaji Fresh Mart. Chandreshbhai (ટામેટા વાળા) has received your order!
                </p>
              </div>

              <!-- Order Code Banner -->
              <div v-if="lastConfirmedOrder" class="bg-emerald-50/90 border border-emerald-300 p-4 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                <div>
                  <span class="text-[10px] uppercase tracking-wider font-extrabold text-emerald-800 block">Your Order ID</span>
                  <span class="text-lg sm:text-xl font-black text-emerald-950 font-mono tracking-wide">
                    #{{ lastConfirmedOrder.order_code }}
                  </span>
                </div>
                <div class="text-right">
                  <span class="text-[10px] uppercase tracking-wider font-extrabold text-emerald-800 block">Total Amount</span>
                  <span class="text-lg sm:text-xl font-black text-emerald-700">
                    ₹{{ lastConfirmedOrder.total_amount }}
                  </span>
                </div>
              </div>

              <!-- Delivery Details Preview -->
              <div v-if="lastConfirmedOrder" class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-left space-y-2.5 text-xs text-slate-700">
                <div class="flex items-start gap-2">
                  <span class="text-base shrink-0">⏰</span>
                  <div>
                    <span class="font-bold text-slate-900 block">Delivery Time Slot:</span>
                    <span class="text-emerald-800 font-extrabold">{{ lastConfirmedOrder.slot || lastConfirmedOrder.delivery_slot || 'Scheduled Slot' }}</span>
                  </div>
                </div>
                <div class="flex items-start gap-2">
                  <span class="text-base shrink-0">📍</span>
                  <div>
                    <span class="font-bold text-slate-900 block">Delivery Address:</span>
                    <span class="text-slate-800">{{ lastConfirmedOrder.address || lastConfirmedOrder.delivery_address || 'Rajkot' }}</span>
                  </div>
                </div>
                <div class="flex items-start gap-2">
                  <span class="text-base shrink-0">💵</span>
                  <div>
                    <span class="font-bold text-slate-900 block">Payment Method:</span>
                    <span class="text-slate-800">{{ lastConfirmedOrder.payment_method || 'Cash / UPI on Delivery' }}</span>
                  </div>
                </div>
              </div>

              <!-- Primary Action Buttons -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <button 
                  @click="goToMyOrders" 
                  class="w-full bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold text-xs sm:text-sm py-3.5 px-4 rounded-2xl shadow-md shadow-emerald-200 transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                  <span>📦 Track Order Status (ઓર્ડર ટ્રેક કરો)</span>
                </button>

                <button 
                  @click="goToShop" 
                  class="w-full bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-800 font-extrabold text-xs sm:text-sm py-3.5 px-4 rounded-2xl border border-slate-300 transition-all flex items-center justify-center gap-2 cursor-pointer"
                >
                  <span>🥦 Continue Shopping (શાકભાજી ખરીદો)</span>
                </button>

                <!-- Immediate Edit Button on Order Placed Screen -->
                <button 
                  v-if="lastConfirmedOrder && !isOrderCutoffPassed(lastConfirmedOrder)"
                  @click="startEditingOrder(lastConfirmedOrder)" 
                  class="sm:col-span-2 w-full bg-amber-50 hover:bg-amber-100 active:scale-95 text-amber-950 font-black text-xs sm:text-sm py-3 px-4 rounded-2xl border border-amber-300 transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs"
                >
                  <span>✏️</span>
                  <span>Edit Items in This Order (આ ઓર્ડરમાં શાકભાજી સુધારો)</span>
                </button>
              </div>

              <!-- Support Notice -->
              <div class="pt-2 text-[11px] text-slate-500">
                Questions about your delivery? Call Gundavadi Hub at 
                <a :href="'tel:' + storeSettings.support_phone" class="text-emerald-700 font-bold underline">
                  +91 {{ storeSettings.support_phone }}
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- ============================================================== -->
        <!-- VIEW 6: DEDICATED FULL-PAGE SAVED ADDRESSES & LOCATION PICKER  -->
        <!-- ============================================================== -->
        <div v-else-if="customerView === 'location'" class="space-y-5 animate-in fade-in duration-150">
          <!-- Top Navigation / Back Bar -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 sm:p-5 rounded-3xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-2.5">
              <button 
                type="button"
                @click="(locationModalMode === 'form' && savedAddresses.length > 0) ? (locationModalMode = 'list') : closeLocationModal()" 
                class="flex items-center gap-2 text-emerald-800 hover:text-emerald-950 font-extrabold text-xs sm:text-sm bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3.5 py-2 rounded-2xl cursor-pointer transition-all shrink-0"
              >
                <span>←</span>
                <span>{{ (locationModalMode === 'form' && savedAddresses.length > 0) ? 'Saved Addresses' : 'Back' }}</span>
              </button>
              <div>
                <h1 class="text-sm sm:text-lg font-black text-slate-900">
                  {{ locationModalMode === 'list' ? 'Select Delivery Address' : (editingAddressId ? 'Edit Delivery Address' : 'Add Delivery Address') }}
                </h1>
                <p class="text-[11px] text-slate-500 font-medium">
                  {{ locationModalMode === 'list' ? 'Home, Office કે અન્ય સરનામું પસંદ કરો' : 'મેપ પર લોકેશન પિન કરો અને સરનામું સેવ કરો' }}
                </p>
              </div>
            </div>

            <div v-if="locationModalMode === 'list'" class="flex items-center gap-2 flex-wrap">
              <button 
                type="button"
                @click="openAddNewAddressForm(true)"
                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-3.5 py-2 rounded-2xl shadow-xs flex items-center gap-1.5 cursor-pointer transition-all active:scale-95"
              >
                <span>🎯</span>
                <span>Use Current GPS</span>
              </button>
              <button 
                type="button"
                @click="openAddNewAddressForm(false)"
                class="bg-slate-900 hover:bg-black text-white text-xs font-extrabold px-3.5 py-2 rounded-2xl shadow-xs flex items-center gap-1.5 cursor-pointer transition-all active:scale-95"
              >
                <span>+</span>
                <span>Add New Address</span>
              </button>
            </div>
          </div>

          <!-- MODE A: SAVED ADDRESSES LIST (FULL-PAGE RESPONSIVE GRID) -->
          <div v-if="locationModalMode === 'list'" class="space-y-4">
            <div v-if="savedAddresses.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
              <div 
                v-for="addr in savedAddresses" 
                :key="addr.id"
                @click="selectSavedAddress(addr)"
                :class="activeSavedAddress && activeSavedAddress.id === addr.id ? 'border-emerald-500 bg-emerald-50/60 ring-2 ring-emerald-500/40 shadow-md' : 'border-slate-200 bg-white hover:border-emerald-300 shadow-2xs'"
                class="p-4 sm:p-5 rounded-3xl border cursor-pointer transition-all space-y-2"
              >
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-black px-2.5 py-1 rounded-xl bg-slate-100 text-slate-800">
                      {{ addr.label === 'Home' ? '🏠' : (addr.label === 'Office' ? '🏢' : '📍') }} {{ addr.label }}
                    </span>
                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-xl">
                      {{ calculateHaversineDistance(storeSettings.hub_latitude, storeSettings.hub_longitude, parseFloat(addr.latitude), parseFloat(addr.longitude)) }} km
                      <template v-if="storeSettings.enable_free_delivery">
                        • Free ₹{{ getFreeDeliveryMinForKm(calculateHaversineDistance(storeSettings.hub_latitude, storeSettings.hub_longitude, parseFloat(addr.latitude), parseFloat(addr.longitude))) }}+
                      </template>
                    </span>
                    <span v-if="activeSavedAddress && activeSavedAddress.id === addr.id" class="text-[10px] font-black text-white bg-emerald-600 px-2.5 py-0.5 rounded-xl">
                      ✓ Active
                    </span>
                  </div>
                  <div class="flex items-center gap-1.5 shrink-0" @click.stop>
                    <button type="button" @click="openEditSavedAddress(addr)" class="px-2.5 py-1.5 text-xs font-bold bg-slate-100 hover:bg-emerald-100 text-slate-700 hover:text-emerald-800 rounded-xl cursor-pointer transition-colors" title="Edit">✏️ Edit</button>
                    <button type="button" @click="deleteSavedAddress(addr.id)" class="px-2 py-1.5 text-xs bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl cursor-pointer transition-colors" title="Delete">🗑️</button>
                  </div>
                </div>
                <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed">{{ addr.address }}</p>
              </div>
            </div>

            <div v-else class="bg-white rounded-3xl p-8 sm:p-12 text-center border border-slate-200 shadow-2xs space-y-3 max-w-lg mx-auto">
              <div class="text-4xl">📍</div>
              <h3 class="text-base sm:text-lg font-black text-slate-900">No Saved Addresses Yet</h3>
              <p class="text-xs text-slate-500">Add your Home or Office address once so you don't have to enter it every time.</p>
              <button type="button" @click="openAddNewAddressForm(false)" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-5 py-2.5 rounded-2xl cursor-pointer shadow-sm">
                + Add Delivery Address
              </button>
            </div>
          </div>

          <!-- MODE B: ADD / EDIT ADDRESS FULL-PAGE FORM (RESPONSIVE 2-COLUMN ON DESKTOP) -->
          <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            
            <!-- Left Column: Search + Google Maps Picker -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-2xs space-y-3.5">
              <!-- Search Area / Society + Current GPS -->
              <div class="flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                    <span v-if="mapSearching" class="inline-block w-3.5 h-3.5 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin"></span>
                    <span v-else>🔍</span>
                  </span>
                  <input 
                    v-model="mapSearchQuery"
                    @input="debounceMapSearch"
                    type="text"
                    placeholder="Search apartment, street, circle (e.g. Indira Circle, Mavdi)..."
                    class="w-full pl-8.5 pr-8 py-2.5 text-xs sm:text-sm bg-slate-50 focus:bg-white border border-slate-300 focus:border-emerald-500 rounded-2xl outline-hidden font-medium"
                  />
                  <button 
                    v-if="mapSearchQuery"
                    type="button"
                    @click="mapSearchQuery = ''; mapSearchResults = []"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-xs text-slate-400 hover:text-slate-700 font-bold cursor-pointer"
                  >✕</button>

                  <!-- Search Results Dropdown -->
                  <div 
                    v-if="mapSearchResults.length > 0"
                    class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl z-30 max-h-60 overflow-y-auto divide-y divide-slate-100"
                  >
                    <button
                      v-for="(place, pIdx) in mapSearchResults"
                      :key="pIdx"
                      type="button"
                      @click="selectMapSearchResult(place)"
                      class="w-full text-left px-3.5 py-2.5 hover:bg-emerald-50 flex items-start gap-2 cursor-pointer transition-colors"
                    >
                      <span class="text-sm shrink-0 mt-0.5">📍</span>
                      <span class="text-xs font-semibold text-slate-800 leading-snug line-clamp-2">{{ place.display_name }}</span>
                    </button>
                  </div>
                </div>

                <button 
                  type="button"
                  @click="detectDraftGpsLocation"
                  :disabled="locationLoading"
                  class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-2xl flex items-center justify-center gap-1.5 shadow-xs cursor-pointer shrink-0 active:scale-95 transition-all"
                >
                  <span v-if="locationLoading" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                  <span v-else>🎯</span>
                  <span>{{ locationLoading ? 'Detecting...' : 'Use Current GPS' }}</span>
                </button>
              </div>

              <!-- Spacious Responsive Google Maps View -->
              <div class="rounded-2xl overflow-hidden border border-slate-200 relative shadow-inner bg-slate-100">
                <div id="location-picker-map" class="w-full h-72 sm:h-96 lg:h-[430px] z-0 bg-slate-100"></div>
                <div class="absolute bottom-2 left-2 right-2 z-10 bg-white/90 backdrop-blur-xs px-3 py-1.5 rounded-xl text-[11px] text-slate-700 flex items-center justify-between shadow-xs border border-slate-200/60 pointer-events-none">
                  <span class="font-bold text-emerald-800">🏪 Gundavadi Hub ➔ 📍 Your Pin</span>
                  <span class="text-slate-500">Tap map or drag pin</span>
                </div>
              </div>
            </div>

            <!-- Right Column: Address Label, Distance & Address Fields -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-2xs space-y-4">
              <!-- Live Distance & Free Delivery Banner -->
              <div class="bg-emerald-50 border border-emerald-200 p-3.5 rounded-2xl space-y-1">
                <div class="flex items-center justify-between text-xs font-black text-emerald-950">
                  <span>
                    <template v-if="addressDraft.latitude && addressDraft.longitude">
                      🛵 Distance: <span class="text-emerald-700">{{ draftDistanceKm }} km</span> from Hub
                    </template>
                    <template v-else>
                      📍 Tap map or search to pin location
                    </template>
                  </span>
                  <span v-if="addressDraft.latitude && addressDraft.longitude" class="bg-emerald-600 text-white text-[10px] px-2 py-0.5 rounded-lg">Pinned ✓</span>
                </div>
                <p v-if="storeSettings.enable_free_delivery" class="text-[11px] font-bold text-emerald-700">
                  🚚 Free Delivery on orders ₹{{ getFreeDeliveryMinForKm(draftDistanceKm) }}+ for this area
                </p>
              </div>

              <!-- Address Label Pills -->
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Save Address As (સરનામાનો પ્રકાર)</label>
                <div class="flex items-center gap-2 flex-wrap">
                  <button 
                    v-for="lbl in ['Home', 'Office', 'Other']" 
                    :key="lbl"
                    type="button"
                    @click="addressDraft.label = lbl"
                    :class="addressDraft.label === lbl ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold border cursor-pointer transition-all"
                  >
                    {{ lbl === 'Home' ? '🏠 Home' : (lbl === 'Office' ? '🏢 Office' : '📍 Other') }}
                  </button>
                </div>
              </div>

              <!-- Structured Address Inputs -->
              <div class="space-y-3">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Flat / House No. / Building (મકાન / ફ્લેટ નં.) <span class="text-rose-500">*</span></label>
                  <input 
                    v-model="addressDraft.houseFlat"
                    type="text"
                    placeholder="e.g. Flat 302, Gokul Heights"
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-medium"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Society / Street / Road (સોસાયટી / શેરી / રોડ) <span class="text-rose-500">*</span></label>
                  <input 
                    v-model="addressDraft.streetRoad"
                    type="text"
                    placeholder="Auto-filled from map or type street/society..."
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-medium"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-500 mb-1">Landmark (ઓળખાણ - Optional)</label>
                  <input 
                    v-model="addressDraft.landmark"
                    type="text"
                    placeholder="e.g. Near Swaminarayan Temple"
                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-medium"
                  />
                </div>
              </div>

              <!-- Save / Cancel Actions -->
              <div class="pt-2 flex items-center gap-2.5">
                <button 
                  type="button" 
                  @click="savedAddresses.length > 0 ? (locationModalMode = 'list') : closeLocationModal()" 
                  class="px-4 py-3 text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-2xl cursor-pointer transition-all"
                >
                  Cancel
                </button>
                <button 
                  type="button" 
                  @click="saveLocationFromModal" 
                  class="flex-1 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-black text-xs sm:text-sm px-5 py-3 rounded-2xl shadow-md shadow-emerald-200 cursor-pointer transition-all"
                >
                  ✓ Save &amp; Use Address
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>

      <!-- BLINKIT / ZOMATO STYLE FLOATING BOTTOM CART BAR (ALL SCREENS: MOBILE, TABLET & DESKTOP) -->
      <div 
        v-if="cartTotalCount > 0 && customerView === 'shop' && !isKeyboardOpen" 
        class="floating-cart-bar fixed bottom-[72px] md:bottom-6 inset-x-3 md:inset-x-auto md:left-1/2 md:-translate-x-1/2 z-40 w-auto md:w-full md:max-w-xl animate-in slide-in-from-bottom-5 duration-200"
      >
        <div 
          id="floating-cart-btn"
          @click="goToCart"
          :class="cartBump ? 'bfm-cart-pop' : ''"
          class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-green-700 text-white p-3 sm:p-3.5 rounded-2xl sm:rounded-3xl shadow-2xl border-2 border-emerald-400/50 flex items-center justify-between gap-3 cursor-pointer select-none hover:shadow-emerald-900/30 active:scale-99 transition-all"
        >
          <!-- Left: Cart Icon, Count & Total Price -->
          <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-xl shrink-0 shadow-inner">
              🛍️
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-1.5 sm:gap-2">
                <span class="font-black text-sm sm:text-base leading-tight truncate">
                  {{ cartTotalCount }} {{ cartTotalCount === 1 ? 'Item' : 'Items' }}
                </span>
                <span class="text-emerald-300">•</span>
                <span class="font-black text-sm sm:text-base text-amber-300 shrink-0">
                  ₹{{ cartTotalPrice }}
                </span>
              </div>
              <p class="text-[10px] sm:text-xs text-emerald-100 font-medium truncate">
                Gundavadi Hub Delivery • Tap to view basket
              </p>
            </div>
          </div>

          <!-- Right: Proceed Action Button (Blinkit / Zomato Style) -->
          <button 
            @click.stop="goToCart" 
            class="bg-white hover:bg-emerald-50 text-emerald-900 font-black text-xs sm:text-sm px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl sm:rounded-2xl shadow-md flex items-center gap-1.5 cursor-pointer shrink-0 transition-transform active:scale-95"
          >
            <span>View Cart</span>
            <span class="text-sm">➔</span>
          </button>
        </div>
      </div>

      <!-- MOBILE BOTTOM APP BAR (BLINKIT / ZEPTO PRODUCTION STYLE) -->
      <nav 
        class="mobile-bottom-nav md:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200 z-30 flex items-center justify-around h-16 safe-bottom shadow-[0_-4px_25px_rgba(0,0,0,0.07)] text-[10px] transition-all duration-150"
      >
        <button 
          @click="goToShop(); window.scrollTo({ top: 0, behavior: 'smooth' })" 
          :class="customerView === 'shop' ? 'text-emerald-700 font-black' : 'text-slate-500 hover:text-emerald-700 font-semibold'"
          class="flex flex-col items-center justify-center flex-1 h-full cursor-pointer transition-colors pt-1.5 pb-1 relative"
        >
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l1.5-5h15L21 9"/>
            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
            <path d="M5 12v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8"/>
            <path d="M9 21v-5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v5"/>
          </svg>
          <span class="mt-1 leading-none tracking-tight">Shop (શાક)</span>
          <span v-if="customerView === 'shop'" class="w-5 h-0.5 bg-emerald-600 rounded-full mt-1"></span>
          <span v-else class="w-5 h-0.5 bg-transparent mt-1"></span>
        </button>

        <button 
          @click="focusMobileSearch" 
          class="flex flex-col items-center justify-center text-slate-500 hover:text-emerald-700 font-semibold flex-1 h-full cursor-pointer transition-colors pt-1.5 pb-1 relative"
        >
          <span class="text-lg leading-none">🔍</span>
          <span class="mt-1 leading-none tracking-tight">Search (શોધો)</span>
          <span class="w-5 h-0.5 bg-transparent mt-1"></span>
        </button>

        <button 
          @click="goToMyOrders" 
          :class="customerView === 'my_orders' ? 'text-emerald-700 font-black' : 'text-slate-500 hover:text-emerald-700 font-semibold'"
          class="flex flex-col items-center justify-center flex-1 h-full relative cursor-pointer transition-colors pt-1.5 pb-1"
        >
          <span class="text-lg leading-none">📦</span>
          <span class="mt-1 leading-none tracking-tight">Orders (ઓર્ડર)</span>
          <span v-if="currentUser && customerOrders.length > 0" class="absolute top-1.5 right-3 sm:right-6 bg-emerald-600 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center shadow-xs">
            {{ customerOrders.length }}
          </span>
          <span v-if="customerView === 'my_orders'" class="w-5 h-0.5 bg-emerald-600 rounded-full mt-1"></span>
          <span v-else class="w-5 h-0.5 bg-transparent mt-1"></span>
        </button>

        <button 
          @click="goToCart" 
          :class="(customerView === 'cart' || customerView === 'checkout') ? 'text-emerald-700 font-black' : 'text-slate-500 hover:text-emerald-700 font-semibold'"
          class="flex flex-col items-center justify-center flex-1 h-full relative cursor-pointer transition-colors pt-1.5 pb-1"
        >
          <span class="text-lg leading-none">🛍️</span>
          <span class="mt-1 leading-none tracking-tight">Cart (કાર્ટ)</span>
          <span v-if="cartTotalCount > 0" class="absolute top-1.5 right-3 sm:right-6 bg-amber-500 text-white text-[9px] font-black px-1 min-w-[16px] h-4 rounded-full flex items-center justify-center shadow-xs">
            {{ cartTotalCount }}
          </span>
          <span v-if="customerView === 'cart' || customerView === 'checkout'" class="w-5 h-0.5 bg-emerald-600 rounded-full mt-1"></span>
          <span v-else class="w-5 h-0.5 bg-transparent mt-1"></span>
        </button>
      </nav>

      <!-- Customer Footer (Fixed on Bottom with mt-auto) -->
      <footer 
        class="mt-auto border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500 shadow-2xs transition-all duration-150"
        :class="(cartTotalCount > 0 && customerView === 'shop') ? 'pb-40 md:pb-24' : 'pb-20 md:pb-6'"
      >
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-start">
            <span class="font-bold text-slate-800">Balaji Fresh Mart</span>
            <span class="font-semibold text-emerald-800">• Founded by Chandreshbhai (ટામેટા વાળા)</span>
            <span>• Gundavadi Main Market, Rajkot (ગુંદાવડી, રાજકોટ)</span>
          </div>

          <div class="flex items-center gap-4 text-xs font-semibold text-slate-600">
            <a :href="'tel:' + (storeSettings.support_phone || '9876543210')" class="hover:text-emerald-700">
              📞 Support: +91 {{ storeSettings.support_phone || '9876543210' }}
            </a>
          </div>

          <p>© 2026 Balaji Fresh Mart • Chandreshbhai (ટામેટા વાળા) • Rajkot, Gujarat</p>
        </div>
      </footer>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 1: CUSTOMER MOBILE OTP + PASSWORD AUTH                   -->
    <!-- ============================================================== -->
    <div 
      v-if="isAuthModalOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-sm w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <button 
          @click="isAuthModalOpen = false" 
          class="absolute top-4 right-4 z-10 text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
        >
          ✕
        </button>

        <div class="p-5 sm:p-6 overflow-y-auto flex-1">
          <div class="text-center mb-4 sm:mb-5">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-2">
              📱
            </div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-800 leading-tight">
              {{ authStepTitle }}
            </h2>
            <p class="text-[11px] sm:text-xs text-slate-500 mt-1">
              {{ authStepSubtitle }}
            </p>
          </div>

        <!-- STEP 1: Mobile Number Input -->
        <div v-if="authStep === 'phone'">
          <form @submit.prevent="handleCheckPhone" class="space-y-3.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number (૧૦ અંકનો મોબાઈલ)</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center font-bold text-slate-500 text-sm">
                  +91
                </span>
                <input 
                  v-model="authPhone" 
                  type="tel" 
                  maxlength="10" 
                  required 
                  placeholder="Enter 10-digit mobile" 
                  class="w-full pl-12 pr-3 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-bold"
                />
              </div>
            </div>

            <div v-if="authError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ authError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="authLoading"
              class="w-full py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="authLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Continue (આગળ વધો) ➔</span>
            </button>
          </form>
        </div>

        <!-- STEP 2A: New User OTP & Set Password -->
        <div v-if="authStep === 'register_otp'">
          <form @submit.prevent="handleRegisterWithOtp" class="space-y-3">
            <div class="bg-emerald-50 border border-emerald-200 p-2 rounded-xl text-[11px] text-emerald-800 flex items-center justify-between">
              <span>OTP sent to: <strong>+91 {{ authPhone }}</strong></span>
              <button type="button" @click="authStep = 'phone'" class="text-emerald-700 underline font-bold">Change</button>
            </div>

            <div v-if="devOtpHint" class="bg-amber-50 border border-amber-200 p-2 rounded-xl text-xs text-amber-900 font-semibold flex items-center justify-between shadow-2xs">
              <span>🔑 Demo OTP: <strong class="text-emerald-800 text-sm font-black">{{ devOtpHint }}</strong></span>
              <button type="button" @click="authOtp = devOtpHint" class="text-[11px] bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold px-2 py-0.5 rounded-lg cursor-pointer transition-colors">
                Auto-fill
              </button>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Enter 4-Digit OTP Code *</label>
              <input 
                v-model="authOtp" 
                @input="authOtp = authOtp.replace(/\D/g, '').slice(0, 4)"
                type="text" 
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4" 
                required 
                placeholder="1234" 
                class="w-full text-center tracking-widest text-lg font-black py-2 border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-mono"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Full Name (તમારું નામ) *</label>
              <input 
                v-model="authName" 
                type="text" 
                required 
                placeholder="e.g. Ramesh Patel" 
                class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Set Password *</label>
              <input 
                v-model="authPassword" 
                type="password" 
                required 
                placeholder="Create password for future logins" 
                class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="authError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ authError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="authLoading"
              class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="authLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Register & Login 🚀</span>
            </button>
          </form>
        </div>

        <!-- STEP 2B: Returning User Password Login -->
        <div v-if="authStep === 'login_password'">
          <form @submit.prevent="handleLoginWithPassword" class="space-y-3.5">
            <div class="bg-slate-100 p-2 rounded-xl text-[11px] text-slate-700 flex items-center justify-between">
              <span>Login: <strong>+91 {{ authPhone }}</strong></span>
              <button type="button" @click="authStep = 'phone'" class="text-emerald-700 underline font-bold">Change</button>
            </div>

            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-bold text-slate-700">Password</label>
                <button type="button" @click="handleSendForgotOtp" class="text-[11px] text-emerald-700 hover:underline font-semibold cursor-pointer">
                  Forgot Password?
                </button>
              </div>
              <input 
                v-model="authPassword" 
                type="password" 
                required 
                placeholder="Enter your password" 
                class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="authError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ authError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="authLoading"
              class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="authLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Sign In ➔</span>
            </button>

            <div class="pt-2.5 border-t border-slate-200 text-center">
              <button 
                type="button" 
                @click="handleSendLoginOtp" 
                class="text-xs text-slate-600 hover:text-emerald-700 font-bold cursor-pointer"
              >
                📲 Or Login Directly with OTP
              </button>
            </div>
          </form>
        </div>

        <!-- STEP 2C: Returning User OTP Login -->
        <div v-if="authStep === 'login_otp'">
          <form @submit.prevent="handleLoginWithOtp" class="space-y-3.5">
            <div class="bg-emerald-50 border border-emerald-200 p-2 rounded-xl text-[11px] text-emerald-800 flex items-center justify-between">
              <span>OTP sent to: <strong>+91 {{ authPhone }}</strong></span>
              <button type="button" @click="authStep = 'login_password'" class="text-emerald-700 underline font-bold">Use Password</button>
            </div>

            <div v-if="devOtpHint" class="bg-amber-50 border border-amber-200 p-2 rounded-xl text-xs text-amber-900 font-semibold flex items-center justify-between shadow-2xs">
              <span>🔑 Demo OTP: <strong class="text-emerald-800 text-sm font-black">{{ devOtpHint }}</strong></span>
              <button type="button" @click="authOtp = devOtpHint" class="text-[11px] bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold px-2 py-0.5 rounded-lg cursor-pointer transition-colors">
                Auto-fill
              </button>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Enter 4-Digit OTP Code *</label>
              <input 
                v-model="authOtp" 
                @input="authOtp = authOtp.replace(/\D/g, '').slice(0, 4)"
                type="text" 
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4" 
                required 
                placeholder="1234" 
                class="w-full text-center tracking-widest text-lg font-black py-2 border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-mono"
              />
            </div>

            <div v-if="authError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ authError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="authLoading"
              class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="authLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Verify & Login ➔</span>
            </button>
          </form>
        </div>

        <!-- STEP 2D: Forgot Password -->
        <div v-if="authStep === 'forgot_password'">
          <form @submit.prevent="handleResetPassword" class="space-y-3">
            <div class="bg-emerald-50 border border-emerald-200 p-2 rounded-xl text-[11px] text-emerald-800">
              Reset password for: <strong>+91 {{ authPhone }}</strong>
            </div>

            <div v-if="devOtpHint" class="bg-amber-50 border border-amber-200 p-2 rounded-xl text-xs text-amber-900 font-semibold flex items-center justify-between shadow-2xs">
              <span>🔑 Demo OTP: <strong class="text-emerald-800 text-sm font-black">{{ devOtpHint }}</strong></span>
              <button type="button" @click="authOtp = devOtpHint" class="text-[11px] bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold px-2 py-0.5 rounded-lg cursor-pointer transition-colors">
                Auto-fill
              </button>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Enter 4-Digit OTP Code *</label>
              <input 
                v-model="authOtp" 
                @input="authOtp = authOtp.replace(/\D/g, '').slice(0, 4)"
                type="text" 
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4" 
                required 
                placeholder="1234" 
                class="w-full text-center tracking-widest text-lg font-black py-2 border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden font-mono"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
              <input 
                v-model="authNewPassword" 
                type="password" 
                required 
                placeholder="Enter new password" 
                class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="authError" class="p-3 bg-rose-50 border border-rose-300 text-rose-800 text-xs rounded-2xl flex items-center gap-2.5 shadow-2xs animate-in fade-in duration-150">
              <span class="w-6 h-6 rounded-full bg-rose-200 text-rose-800 flex items-center justify-center shrink-0 text-xs font-black">✕</span>
              <span class="font-bold leading-tight">{{ authError }}</span>
            </div>

            <button 
              type="submit" 
              :disabled="authLoading"
              class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-98 text-white rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-emerald-200 transition-all cursor-pointer flex items-center justify-center gap-2"
            >
              <span v-if="authLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Reset Password & Login ➔</span>
            </button>
          </form>
        </div>
        </div>

      </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: CUSTOMER PROFILE                                      -->
    <!-- ============================================================== -->
    <div 
      v-if="isProfileModalOpen && currentUser" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-sm sm:max-w-lg w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <button 
          @click="isProfileModalOpen = false" 
          class="absolute top-4 right-4 z-10 text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
        >
          ✕
        </button>

        <div class="p-4 sm:p-6 overflow-y-auto flex-1">
          <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-200">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg font-bold">
              {{ currentUser.name.charAt(0).toUpperCase() }}
            </div>
            <div>
              <h2 class="font-extrabold text-slate-800 text-base leading-tight">{{ currentUser.name }}</h2>
              <p class="text-[11px] text-slate-500 font-medium">📞 +91 {{ currentUser.phone }}</p>
            </div>
          </div>

          <!-- Dedicated Orders Direct Link Card -->
          <div class="mb-4 bg-linear-to-r from-emerald-900 via-emerald-800 to-green-900 text-white rounded-2xl p-4 shadow-sm flex items-center justify-between gap-3">
            <div>
              <div class="flex items-center gap-1.5">
                <span class="text-base">📦</span>
                <span class="text-xs sm:text-sm font-black block">My Orders & Live Tracking</span>
              </div>
              <p class="text-[11px] text-emerald-100 mt-0.5">
                {{ customerOrders.length > 0 ? customerOrders.length + ' orders • Track delivery route & reorder' : 'View past receipts & live delivery status' }}
              </p>
            </div>
            <button 
              @click="goToMyOrders" 
              class="bg-white hover:bg-emerald-50 text-emerald-900 font-extrabold text-xs px-3.5 py-2 rounded-xl shadow-xs cursor-pointer shrink-0 transition-all flex items-center gap-1 active:scale-95"
            >
              <span>View Orders</span>
              <span>➔</span>
            </button>
          </div>

          <div class="border-t border-slate-200 pt-3">
            <h3 class="font-bold text-slate-800 text-xs mb-2.5 flex items-center gap-1.5">
              <span>🔒</span>
              <span>Change Account Password</span>
            </h3>
          <form @submit.prevent="handleChangePassword" class="space-y-2.5">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
              <input 
                v-model="changePasswordForm.current" 
                type="password" 
                required 
                placeholder="Current password" 
                class="w-full px-3 py-1.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
              <input 
                v-model="changePasswordForm.new" 
                type="password" 
                required 
                placeholder="New password" 
                class="w-full px-3 py-1.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:border-emerald-500 outline-hidden"
              />
            </div>

            <div v-if="changePasswordError" class="p-2 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-medium">
              {{ changePasswordError }}
            </div>

            <button 
              type="submit" 
              class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer"
            >
              Update Password
            </button>
          </form>
        </div>

        </div>

        <div class="p-3 border-t border-slate-200 bg-slate-50 flex justify-end shrink-0">
          <button 
            @click="handleCustomerLogout" 
            class="text-xs text-rose-600 hover:text-rose-800 font-bold px-3 py-1.5 hover:bg-rose-100 rounded-lg cursor-pointer transition-colors"
          >
            🚪 Logout (લૉગ આઉટ)
          </button>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 5: PACKING CHECKLIST MODAL (FOR FATHER AT GUNDAVADI)     -->
    <!-- ============================================================== -->
    <div 
      v-if="isPackingListOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-md w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
          <div class="flex items-center gap-2">
            <span class="text-2xl">📋</span>
            <div>
              <h2 class="font-black text-slate-800 text-sm sm:text-base leading-tight">Gundavadi Hub Packing Checklist</h2>
              <p class="text-[11px] text-slate-500">Quantities for slot: <strong>{{ adminSelectedSlotFilter === 'all' ? 'All Slots' : adminSelectedSlotFilter }}</strong></p>
            </div>
          </div>
          <button 
            @click="isPackingListOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
          >
            ✕
          </button>
        </div>

        <!-- Scrollable Body -->
        <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-3">
          <div 
            v-for="prod in productWiseAggregation" 
            :key="prod.name"
            class="p-3 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-2"
          >
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-2 min-w-0">
                <input type="checkbox" class="rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer w-4 h-4" />
                <img 
                  :src="prod.image || getFallbackImage(prod.name)" 
                  :alt="prod.name" 
                  class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0"
                />
                <span class="font-black text-xs text-slate-800 truncate">{{ prod.name }}</span>
              </div>
              <span class="font-black text-xs text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-lg shrink-0">
                {{ prod.totalEstimatedKg }} kg Total
              </span>
            </div>

            <!-- Packets Breakdown -->
            <div class="flex flex-wrap gap-1.5 pl-6">
              <span 
                v-for="(count, unit) in prod.packets" 
                :key="unit"
                class="bg-white text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-md border border-slate-200"
              >
                📦 {{ count }} × {{ unit }}
              </span>
            </div>
          </div>

          <div v-if="productWiseAggregation.length === 0" class="py-8 text-center text-slate-400 text-xs">
            No pending items to pack for this filter.
          </div>
        </div>

        <!-- Pinned Footer -->
        <div class="p-3.5 border-t border-slate-100 bg-slate-50 flex justify-end shrink-0">
          <button 
            @click="isPackingListOpen = false" 
            class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold cursor-pointer transition-colors"
          >
            Done (પૂર્ણ)
          </button>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 6: ADD / EDIT PRODUCT MODAL (ADMIN ONLY)                 -->
    <!-- ============================================================== -->
    <div 
      v-if="isProductModalOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-md w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
          <div>
            <h2 class="font-black text-slate-800 text-base mb-0.5">
              {{ editingProductId ? 'Edit Product' : 'Add New Product' }}
            </h2>
            <p class="text-[11px] text-slate-500">Manage product details and 500g / 1kg weight tiers</p>
          </div>
          <button 
            @click="isProductModalOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
          >
            ✕
          </button>
        </div>

        <form @submit.prevent="saveProduct" class="flex flex-col flex-1 overflow-hidden min-h-0">
          <!-- Scrollable Body -->
          <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Product Name (English / Gujarati) *</label>
              <input 
                v-model="productForm.name" 
                type="text" 
                required 
                placeholder="e.g. Fresh Red Carrot / Gajar (ગાજર)" 
                class="w-full px-3 py-1.5 text-xs sm:text-sm border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-medium"
              />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <div class="min-w-0">
                <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                <select 
                  v-model="productForm.category_id" 
                  required
                  class="w-full max-w-full px-2.5 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-semibold truncate bg-white"
                >
                  <option v-for="cat in adminCategoriesList" :key="cat.slug" :value="cat.slug">
                    {{ cat.name }}
                  </option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Primary Unit (Base) *</label>
                <input 
                  v-model="productForm.unit" 
                  type="text" 
                  required 
                  placeholder="1 kg" 
                  class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Photo Image URL</label>
              <input 
                v-model="productForm.image" 
                type="url" 
                placeholder="https://images.unsplash.com/..." 
                class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 text-xs"
              />
            </div>

            <!-- DYNAMIC WEIGHT OPTIONS BUILDER -->
            <div class="bg-slate-50 p-2.5 rounded-2xl border border-slate-200">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-800">Weight & Price Options (500g, 1kg etc.)</span>
                <button 
                  type="button" 
                  @click="addWeightOption" 
                  class="text-[11px] font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-100/60 px-2 py-0.5 rounded-lg cursor-pointer"
                >
                  + Add Option
                </button>
              </div>

              <div class="space-y-1.5 max-h-36 overflow-y-auto pr-0.5">
                <div 
                  v-for="(opt, idx) in productForm.unit_options" 
                  :key="idx" 
                  class="flex items-center gap-1.5 bg-white p-1.5 rounded-xl border border-slate-200"
                >
                  <input 
                    v-model="opt.unit" 
                    type="text" 
                    placeholder="500 g / 1 kg" 
                    class="flex-1 px-2 py-1 text-xs border border-slate-200 rounded-lg outline-hidden font-medium"
                  />
                  <div class="flex items-center gap-1">
                    <span class="text-xs text-slate-500 font-bold">₹</span>
                    <input 
                      v-model.number="opt.price" 
                      type="number" 
                      placeholder="Price" 
                      class="w-16 px-1.5 py-1 text-xs border border-slate-200 rounded-lg outline-hidden font-bold"
                    />
                  </div>
                  <button 
                    type="button" 
                    @click="removeWeightOption(idx)" 
                    class="text-rose-500 hover:text-rose-700 text-xs font-bold px-1.5 cursor-pointer"
                  >
                    ✕
                  </button>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-4 pt-1">
              <label class="flex items-center gap-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="productForm.is_fresh_today" 
                  class="rounded text-emerald-600 focus:ring-emerald-500"
                />
                <span>Fresh Harvest Today</span>
              </label>

              <label class="flex items-center gap-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="productForm.in_stock" 
                  class="rounded text-emerald-600 focus:ring-emerald-500"
                />
                <span>In Stock</span>
              </label>
            </div>
          </div>

          <!-- Pinned Footer -->
          <div class="p-3.5 border-t border-slate-100 bg-slate-50 flex gap-2 shrink-0">
            <button 
              type="button" 
              @click="isProductModalOpen = false" 
              class="flex-1 py-2 text-xs font-bold rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 cursor-pointer"
            >
              Cancel
            </button>
            <button 
              type="submit" 
              class="flex-2 py-2 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs cursor-pointer"
            >
              {{ editingProductId ? 'Save Changes' : 'Create Product' }}
            </button>
          </div>
        </form>
      </div>
    </div>


    <!-- ============================================================== -->
    <!-- MODAL 7: ADD / EDIT CATEGORY MODAL (ADMIN ONLY)                -->
    <!-- ============================================================== -->
    <div 
      v-if="isCategoryModalOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-sm w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
          <div>
            <h2 class="font-black text-slate-800 text-base mb-0.5">
              {{ editingCategoryId ? 'Edit Category' : 'Add New Category' }}
            </h2>
            <p class="text-[11px] text-slate-500">Categories organize vegetables and fruits across the store</p>
          </div>
          <button 
            @click="isCategoryModalOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
          >
            ✕
          </button>
        </div>

        <form @submit.prevent="saveCategory" class="flex flex-col flex-1 overflow-hidden min-h-0">
          <!-- Scrollable Body -->
          <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Category Name *</label>
              <input 
                v-model="categoryForm.name" 
                type="text" 
                required 
                placeholder="e.g. Fresh Vegetables (શાકભાજી)" 
                class="w-full px-3 py-1.5 text-xs sm:text-sm border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-medium"
              />
            </div>

            <div class="grid grid-cols-2 gap-2">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Slug (URL Key)</label>
                <input 
                  v-model="categoryForm.slug" 
                  type="text" 
                  placeholder="vegetables" 
                  class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 font-mono text-xs"
                />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Icon Emoji</label>
                <input 
                  v-model="categoryForm.icon" 
                  type="text" 
                  placeholder="🥬 / 🍎" 
                  class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 text-center text-sm"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Category Image URL (Optional)</label>
              <input 
                v-model="categoryForm.image" 
                type="url" 
                placeholder="https://images.unsplash.com/..." 
                class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500 text-xs"
              />
            </div>

            <div class="flex items-center gap-2 pt-1">
              <input 
                id="catActive" 
                type="checkbox" 
                v-model="categoryForm.is_active" 
                class="rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer"
              />
              <label for="catActive" class="text-xs font-bold text-slate-700 cursor-pointer">
                Active Category (Display on live website)
              </label>
            </div>
          </div>

          <!-- Pinned Footer -->
          <div class="p-3.5 border-t border-slate-100 bg-slate-50 flex gap-2 shrink-0">
            <button 
              type="button" 
              @click="isCategoryModalOpen = false" 
              class="flex-1 py-2 text-xs font-bold rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 cursor-pointer"
            >
              Cancel
            </button>
            <button 
              type="submit" 
              class="flex-2 py-2 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs cursor-pointer"
            >
              {{ editingCategoryId ? 'Save Changes' : 'Create Category' }}
            </button>
          </div>
        </form>
      </div>
    </div>


    <!-- ADMIN CHANGE PASSWORD MODAL -->
    <div 
      v-if="isAdminChangePasswordOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-sm w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
          <div class="flex items-center gap-2">
            <span class="text-xl">🔑</span>
            <h3 class="font-black text-slate-800 text-base">Change Admin Password</h3>
          </div>
          <button 
            @click="isAdminChangePasswordOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer"
          >
            ✕
          </button>
        </div>

        <form @submit.prevent="handleDashboardAdminChangePassword" class="flex flex-col flex-1 overflow-hidden min-h-0">
          <!-- Scrollable Body -->
          <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-3">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
              <input 
                v-model="dashboardPasswordForm.current" 
                type="password" 
                required 
                placeholder="Enter current password"
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
              <input 
                v-model="dashboardPasswordForm.new" 
                type="password" 
                required 
                placeholder="Minimum 4 characters"
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
              <input 
                v-model="dashboardPasswordForm.confirm" 
                type="password" 
                required 
                placeholder="Re-enter new password"
                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 outline-hidden font-medium"
              />
            </div>

            <div v-if="dashboardPasswordError" class="p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl font-medium">
              {{ dashboardPasswordError }}
            </div>
          </div>

          <!-- Pinned Footer -->
          <div class="p-3.5 border-t border-slate-100 bg-slate-50 flex gap-2 shrink-0">
            <button 
              type="button" 
              @click="isAdminChangePasswordOpen = false" 
              class="flex-1 py-2.5 text-xs font-bold rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 cursor-pointer"
            >
              Cancel
            </button>
            <button 
              type="submit" 
              :disabled="dashboardPasswordLoading"
              class="flex-2 py-2.5 text-xs font-bold rounded-xl bg-amber-600 hover:bg-amber-700 text-white shadow-xs cursor-pointer flex items-center justify-center gap-1.5"
            >
              <span v-if="dashboardPasswordLoading" class="inline-block w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
              <span>Save Password 💾</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 8: CUSTOMER ORDER HISTORY (ADMIN ONLY)                   -->
    <!-- ============================================================== -->
    <div 
      v-if="isCustomerHistoryModalOpen && adminSelectedCustomerForHistory" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs"
    >
      <div class="bg-white rounded-3xl max-w-lg w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg font-black shrink-0">
              👤
            </div>
            <div class="min-w-0">
              <h2 class="font-black text-slate-800 text-sm sm:text-base leading-tight truncate">
                {{ adminSelectedCustomerForHistory.name }}
              </h2>
              <p class="text-[11px] text-slate-500">
                📞 +91 {{ adminSelectedCustomerForHistory.phone }} • {{ adminSelectedCustomerForHistory.orders_count }} total orders (₹{{ adminSelectedCustomerForHistory.total_spent }})
              </p>
            </div>
          </div>
          <button 
            @click="isCustomerHistoryModalOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer shrink-0"
          >
            ✕
          </button>
        </div>

        <!-- Scrollable Orders List -->
        <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-3">
          <div v-if="!adminSelectedCustomerForHistory.recent_orders || adminSelectedCustomerForHistory.recent_orders.length === 0" class="py-12 text-center text-slate-400">
            <span class="text-3xl block mb-2">🛒</span>
            <p class="text-xs font-bold text-slate-600">No past orders recorded for this customer.</p>
          </div>

          <div 
            v-for="order in adminSelectedCustomerForHistory.recent_orders" 
            :key="order.id"
            class="bg-slate-50/70 p-3.5 rounded-2xl border border-slate-200 space-y-2.5"
          >
            <div class="flex items-center justify-between gap-2">
              <div>
                <div class="flex items-center gap-1.5 flex-wrap">
                  <span class="font-black text-xs sm:text-sm text-slate-900">#{{ order.order_code }}</span>
                  <span class="text-[10px] text-slate-400 font-medium">• {{ formatDate(order.created_at) }}</span>
                </div>
                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100/70 border border-emerald-200 px-1.5 py-0.2 rounded-md inline-block mt-0.5">
                  ⏰ {{ order.slot }}
                </span>
              </div>
              <div class="text-right shrink-0">
                <span :class="getOrderStatusClass(order.status)" class="text-[10px] font-black px-2 py-0.5 rounded-lg uppercase tracking-wider block mb-1">
                  {{ order.status }}
                </span>
                <span class="text-xs font-black text-emerald-800 block">₹{{ order.total_amount }}</span>
              </div>
            </div>

            <!-- Items -->
            <div class="text-xs space-y-1">
              <span class="text-[10px] text-slate-400 font-bold block">Items in this basket:</span>
              <div class="flex flex-wrap gap-1">
                <span 
                  v-for="it in getOrderItems(order)" 
                  :key="it.id" 
                  class="bg-white text-slate-700 text-[10px] px-2 py-0.5 rounded-md border border-slate-200 font-medium"
                >
                  {{ it.name }} ({{ it.unit || '1 unit' }}) × {{ it.qty }}
                </span>
              </div>
            </div>

            <!-- Address -->
            <div class="text-[10px] text-slate-500 pt-1 border-t border-slate-200/60 flex items-center justify-between">
              <span>📍 {{ order.address }}</span>
              <span class="font-bold text-slate-600">{{ order.payment_method }}</span>
            </div>
          </div>
        </div>

        <!-- Pinned Footer -->
        <div class="p-3 border-t border-slate-100 bg-slate-50 flex items-center justify-between shrink-0">
          <a :href="'tel:' + adminSelectedCustomerForHistory.phone" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
            <span>📞 Call Customer (+91 {{ adminSelectedCustomerForHistory.phone }})</span>
          </a>
          <button 
            @click="isCustomerHistoryModalOpen = false" 
            class="px-4 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold cursor-pointer"
          >
            Close
          </button>
        </div>
      </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 9: CUSTOMER & ADMIN EDIT ORDER MODAL                     -->
    <!-- ============================================================== -->
    <div 
      v-if="isEditOrderModalOpen && editingOrder" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
    >
      <div class="bg-white rounded-3xl max-w-xl w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[92vh] my-auto flex flex-col shadow-2xl border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Pinned Modal Header -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-slate-50/80 shrink-0">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="text-2xl shrink-0">✏️</span>
            <div class="min-w-0">
              <h3 class="text-sm sm:text-base font-extrabold text-slate-800 truncate">
                Edit Order #{{ editingOrder.order_code }} (ઓર્ડરમાં સુધારો)
              </h3>
              <p class="text-[11px] text-emerald-700 font-bold">
                ⏰ Slot: {{ editingOrder.slot }} • Modify items before closing
              </p>
            </div>
          </div>
          <button 
            @click="isEditOrderModalOpen = false" 
            class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1 cursor-pointer shrink-0"
            title="Close"
          >
            ✕
          </button>
        </div>

        <!-- Scrollable Modal Body -->
        <div class="p-4 sm:p-6 overflow-y-auto space-y-4 text-xs">
          
          <!-- Notice -->
          <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-2xl flex items-center gap-2 text-emerald-900 text-xs">
            <span class="text-base shrink-0">🛒</span>
            <span>You can adjust vegetable quantities, remove items, or add fresh items from the store. Changes will be updated immediately.</span>
          </div>

          <!-- Items in Order -->
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <span class="font-extrabold text-slate-800 text-xs">Basket Items (શાકભાજીની થેલી):</span>
              <span class="text-[11px] text-slate-500 font-bold">{{ editOrderItems.length }} unique items</span>
            </div>

            <div class="space-y-2">
              <div 
                v-for="(item, idx) in editOrderItems" 
                :key="item.id || idx"
                class="p-2.5 sm:p-3 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-3"
              >
                <!-- Thumbnail & Name -->
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                  <img 
                    :src="item.image || getFallbackImage(item.name)" 
                    :alt="item.name" 
                    class="w-10 h-10 object-cover rounded-xl border border-slate-200 shrink-0"
                  />
                  <div class="min-w-0">
                    <span class="font-bold text-slate-900 block truncate text-xs">{{ item.name }}</span>
                    <span class="text-[10px] text-slate-500 block">{{ item.unit || '1 unit' }} • ₹{{ item.price }}</span>
                  </div>
                </div>

                <!-- Quantity Controls -->
                <div class="flex items-center gap-2 shrink-0">
                  <div class="flex items-center bg-white rounded-xl border border-slate-200 p-0.5 shadow-2xs">
                    <button 
                      type="button" 
                      @click="editOrderDecrementItem(idx)"
                      class="w-7 h-7 flex items-center justify-center font-bold text-slate-600 hover:bg-slate-100 rounded-lg cursor-pointer active:scale-90"
                      title="Decrease quantity"
                    >
                      -
                    </button>
                    <span class="w-8 text-center font-black text-slate-900 text-xs">
                      {{ item.qty }}
                    </span>
                    <button 
                      type="button" 
                      @click="editOrderIncrementItem(idx)"
                      class="w-7 h-7 flex items-center justify-center font-bold text-emerald-700 hover:bg-emerald-50 rounded-lg cursor-pointer active:scale-90"
                      title="Increase quantity"
                    >
                      +
                    </button>
                  </div>

                  <span class="font-extrabold text-emerald-800 w-12 text-right text-xs">
                    ₹{{ item.price * (item.qty || 1) }}
                  </span>

                  <!-- Remove Item -->
                  <button 
                    type="button" 
                    @click="editOrderRemoveItem(idx)"
                    class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-1.5 rounded-lg cursor-pointer transition-all"
                    title="Remove item"
                  >
                    ✕
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Add More Items from Store -->
          <div class="bg-slate-50/70 p-3 sm:p-3.5 rounded-2xl border border-dashed border-slate-300 space-y-2">
            <div class="flex items-center justify-between">
              <span class="font-bold text-slate-700 text-xs flex items-center gap-1">
                <span>➕</span> Add More Fresh Vegetables / Fruits:
              </span>
            </div>
            <div class="flex items-center gap-2">
              <select 
                v-model="editOrderSelectedProductToAdd" 
                class="flex-1 px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl outline-hidden font-medium text-slate-700"
              >
                <option :value="null">-- Choose item to add to basket --</option>
                <option 
                  v-for="p in products.filter(pr => pr.in_stock)" 
                  :key="p.id" 
                  :value="p"
                >
                  {{ p.name }} (₹{{ p.price }}/{{ p.unit || '1kg' }})
                </option>
              </select>
              <button 
                type="button" 
                @click="if (editOrderSelectedProductToAdd) { editOrderAddProduct(editOrderSelectedProductToAdd); editOrderSelectedProductToAdd = null; }"
                :disabled="!editOrderSelectedProductToAdd"
                :class="editOrderSelectedProductToAdd ? 'bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer active:scale-95' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 transition-all shadow-2xs"
              >
                Add Item
              </button>
            </div>
          </div>

          <!-- Editable Delivery Address -->
          <div class="space-y-1">
            <label class="block font-bold text-slate-700 text-xs">
              Delivery Address (ડિલિવરી સરનામું):
            </label>
            <textarea 
              v-model="editOrderAddress" 
              rows="2" 
              class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl outline-hidden focus:border-emerald-500 font-medium text-slate-800 leading-relaxed"
              placeholder="House/Flat No, Street, Landmark..."
            ></textarea>
          </div>

          <!-- Financial Calculation Breakdown -->
          <div class="bg-emerald-50/70 p-3.5 sm:p-4 rounded-2xl border border-emerald-200 space-y-1.5">
            <div class="flex items-center justify-between text-xs text-slate-600">
              <span>Updated Items Subtotal:</span>
              <span class="font-black text-slate-900">₹{{ editOrderSubtotal }}</span>
            </div>
            <div class="flex items-center justify-between text-xs text-slate-600">
              <span>Delivery Charge (Gundavadi Hub):</span>
              <span class="font-bold text-emerald-800">
                {{ editOrderDeliveryFee === 0 ? 'FREE' : '₹' + editOrderDeliveryFee }}
              </span>
            </div>
            <div class="pt-1.5 border-t border-emerald-200 flex items-center justify-between text-sm">
              <span class="font-black text-slate-900">Updated Total:</span>
              <span class="font-black text-emerald-800 text-base">₹{{ editOrderTotal }}</span>
            </div>
          </div>

        </div>

        <!-- Pinned Modal Footer -->
        <div class="p-3 sm:p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between shrink-0 gap-2">
          <button 
            type="button" 
            @click="isEditOrderModalOpen = false" 
            class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold cursor-pointer transition-all"
          >
            Cancel / Keep Original
          </button>
          <button 
            type="button" 
            @click="saveOrderEdits" 
            :disabled="editOrderSaving || editOrderItems.length === 0"
            :class="editOrderSaving || editOrderItems.length === 0 ? 'bg-emerald-300 text-white cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer active:scale-95 shadow-md shadow-emerald-200'"
            class="px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition-all"
          >
            <span v-if="editOrderSaving">⏳ Saving Changes...</span>
            <span v-else>💾 Save Order Changes (સુધારો સેવ કરો)</span>
          </button>
        </div>

      </div>
    </div>

    <!-- UNIVERSAL PROPER POPUP MODAL (REPLACES BROWSER ALERTS & CONFIRMS) -->
    <div 
      v-if="appPopup.isOpen" 
      class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/60 backdrop-blur-sm overflow-y-auto animate-in fade-in duration-200"
      @click.self="handlePopupBackdrop"
    >
      <div 
        class="bg-white rounded-3xl border border-slate-100 shadow-2xl p-6 sm:p-7 max-w-sm sm:max-w-md w-full text-center space-y-4 my-auto animate-in zoom-in-95 duration-200 select-none relative overflow-hidden"
      >
        <!-- Top Glow Strip -->
        <div 
          class="absolute top-0 inset-x-0 h-1.5"
          :class="{
            'bg-emerald-500': appPopup.type === 'success' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'emerald'),
            'bg-rose-500': appPopup.type === 'error' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'danger'),
            'bg-amber-500': appPopup.type === 'warning' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'amber'),
            'bg-sky-500': appPopup.type === 'info'
          }"
        ></div>

        <!-- Animated Badge Icon -->
        <div class="mx-auto w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center text-2xl sm:text-3xl shadow-sm"
          :class="{
            'bg-emerald-100 text-emerald-700 ring-8 ring-emerald-50': appPopup.type === 'success' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'emerald'),
            'bg-rose-100 text-rose-700 ring-8 ring-rose-50': appPopup.type === 'error' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'danger'),
            'bg-amber-100 text-amber-800 ring-8 ring-amber-50': appPopup.type === 'warning' || (appPopup.type === 'confirm' && appPopup.confirmColor === 'amber'),
            'bg-sky-100 text-sky-700 ring-8 ring-sky-50': appPopup.type === 'info'
          }"
        >
          <span v-if="appPopup.type === 'success'">✓</span>
          <span v-else-if="appPopup.type === 'error'">✕</span>
          <span v-else-if="appPopup.type === 'warning' || appPopup.confirmColor === 'danger'">⚠️</span>
          <span v-else-if="appPopup.type === 'confirm'">❓</span>
          <span v-else>ℹ️</span>
        </div>

        <!-- Title -->
        <div class="space-y-1.5">
          <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
            {{ appPopup.title }}
          </h3>
          <!-- Message -->
          <p class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">
            {{ appPopup.message }}
          </p>
        </div>

        <!-- Action Buttons -->
        <div v-if="appPopup.isConfirm" class="grid grid-cols-2 gap-3 pt-2">
          <button 
            type="button" 
            @click="handlePopupCancel"
            class="w-full bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 font-extrabold text-xs sm:text-sm py-3 px-4 rounded-2xl border border-slate-200 transition-all cursor-pointer"
          >
            {{ appPopup.cancelText || 'Cancel' }}
          </button>
          <button 
            type="button" 
            @click="handlePopupConfirm"
            :class="{
              'bg-rose-600 hover:bg-rose-700 text-white shadow-rose-200': appPopup.confirmColor === 'danger',
              'bg-emerald-600 hover:bg-emerald-700 text-white shadow-emerald-200': appPopup.confirmColor === 'emerald' || !appPopup.confirmColor,
              'bg-amber-500 hover:bg-amber-600 text-white shadow-amber-200': appPopup.confirmColor === 'amber'
            }"
            class="w-full active:scale-95 font-black text-xs sm:text-sm py-3 px-4 rounded-2xl shadow-md transition-all cursor-pointer"
          >
            {{ appPopup.confirmText || 'Yes, Confirm' }}
          </button>
        </div>

        <!-- Single Action Button for Alerts / Notices -->
        <div v-else class="pt-2">
          <button 
            type="button" 
            @click="handlePopupCancel"
            class="w-full bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-black text-xs sm:text-sm py-3 px-5 rounded-2xl shadow-md shadow-emerald-200 transition-all cursor-pointer"
          >
            {{ appPopup.confirmText || 'OK, Got it (સમજાઈ ગયું)' }}
          </button>
        </div>

      </div>
    </div>

    <!-- PRO FLOATING TOAST NOTIFICATIONS (TOP FLOATING CARD - NEVER CUT OFF) -->
    <div 
      class="fixed top-4 sm:top-6 inset-x-3 sm:inset-x-auto sm:right-6 sm:w-96 z-50 pointer-events-none transition-all duration-300"
      :class="toast.show ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 -translate-y-4 scale-95 pointer-events-none'"
    >
      <div 
        v-if="toast.show"
        @click="hideToast"
        class="pointer-events-auto bg-white rounded-2xl shadow-2xl border p-3.5 sm:p-4 flex items-start gap-3 relative overflow-hidden backdrop-blur-md cursor-pointer transition-all active:scale-98 select-none"
        :class="{
          'border-emerald-300 ring-4 ring-emerald-500/10 shadow-emerald-950/10': toast.type === 'success',
          'border-rose-300 ring-4 ring-rose-500/10 shadow-rose-950/10': toast.type === 'error',
          'border-amber-300 ring-4 ring-amber-500/10 shadow-amber-950/10': toast.type === 'warning',
          'border-sky-300 ring-4 ring-sky-500/10 shadow-sky-950/10': toast.type === 'info'
        }"
      >
        <!-- Accent Top Bar -->
        <div 
          class="absolute top-0 inset-x-0 h-1"
          :class="{
            'bg-gradient-to-r from-emerald-500 to-green-400': toast.type === 'success',
            'bg-gradient-to-r from-rose-500 to-red-400': toast.type === 'error',
            'bg-gradient-to-r from-amber-500 to-yellow-400': toast.type === 'warning',
            'bg-gradient-to-r from-sky-500 to-blue-400': toast.type === 'info'
          }"
        ></div>

        <!-- Left Icon Badge -->
        <div 
          class="w-10 h-10 rounded-2xl flex items-center justify-center text-lg shrink-0 shadow-xs font-black"
          :class="{
            'bg-emerald-100 text-emerald-700': toast.type === 'success',
            'bg-rose-100 text-rose-700': toast.type === 'error',
            'bg-amber-100 text-amber-800': toast.type === 'warning',
            'bg-sky-100 text-sky-700': toast.type === 'info'
          }"
        >
          <span v-if="toast.type === 'success'">✓</span>
          <span v-else-if="toast.type === 'error'">✕</span>
          <span v-else-if="toast.type === 'warning'">⚠️</span>
          <span v-else>ℹ️</span>
        </div>

        <!-- Message Content -->
        <div class="flex-1 min-w-0 pr-1">
          <div class="flex items-center justify-between gap-1">
            <h4 
              class="text-xs font-black tracking-tight"
              :class="{
                'text-emerald-900': toast.type === 'success',
                'text-rose-900': toast.type === 'error',
                'text-amber-950': toast.type === 'warning',
                'text-sky-950': toast.type === 'info'
              }"
            >
              {{ toast.title }}
            </h4>
            <span class="text-[10px] text-slate-400 font-medium">tap to dismiss</span>
          </div>
          <p class="text-xs text-slate-700 font-bold mt-0.5 leading-snug break-words">
            {{ toast.message }}
          </p>
        </div>

        <!-- Dismiss Button -->
        <button 
          type="button" 
          @click.stop="hideToast" 
          class="text-slate-400 hover:text-slate-700 w-6 h-6 rounded-full flex items-center justify-center hover:bg-slate-100 text-xs font-bold cursor-pointer shrink-0 transition-colors"
          title="Dismiss"
        >
          ✕
        </button>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const currentRoute = ref(
  (typeof window !== 'undefined' && (window.location.pathname.startsWith('/admin_login') || window.location.pathname.startsWith('/admin') || window.__INITIAL_VIEW__ === 'admin')) ? 'admin' : 'shop'
);

// Customer Storefront View: 'shop', 'cart', 'checkout', 'order_confirmed', 'my_orders'
function detectInitialCustomerView() {
  if (typeof window === 'undefined') return 'shop';
  const path = window.location.pathname;
  const serverView = window.__INITIAL_VIEW__;

  if (serverView === 'cart' || path === '/cart') return 'cart';
  if (serverView === 'checkout' || path === '/checkout') return 'checkout';
  if (serverView === 'order_confirmed' || path === '/order-confirmed') return 'order_confirmed';
  if (serverView === 'my_orders' || path === '/my-orders') return 'my_orders';
  if (serverView === 'location' || path === '/location') return 'location';
  if (serverView === 'shop' || path === '/shop') return 'shop';

  try {
    const saved = localStorage.getItem('bfm_customer_view');
    if (saved && ['shop', 'cart', 'checkout', 'order_confirmed', 'my_orders', 'location'].includes(saved)) {
      if (path === '/' || path === '') return saved;
    }
  } catch (e) {}
  return 'shop';
}

const customerView = ref(detectInitialCustomerView());
const previousCustomerView = ref('shop');
const lastConfirmedOrder = ref(null);
try {
  const savedOrder = localStorage.getItem('bfm_last_confirmed_order');
  if (savedOrder) {
    lastConfirmedOrder.value = JSON.parse(savedOrder);
  }
} catch (e) {}
const customerOrdersSearch = ref('');
const customerOrdersStatusFilter = ref('all');
const customerOrdersDateFilter = ref('all'); // 'all' | 'today' | 'week' | 'month' | 'custom'
const customerOrdersCustomDate = ref('');
const expandedCustomerOrderIds = ref({});
const expandedAdminOrderIds = ref({});

function isCustomerOrderExpanded(orderId) {
  return Boolean(expandedCustomerOrderIds.value[orderId]);
}

function toggleCustomerOrderDetails(orderId) {
  expandedCustomerOrderIds.value[orderId] = !expandedCustomerOrderIds.value[orderId];
}

function isAdminOrderExpanded(orderId) {
  return Boolean(expandedAdminOrderIds.value[orderId]);
}

function toggleAdminOrderDetails(orderId) {
  expandedAdminOrderIds.value[orderId] = !expandedAdminOrderIds.value[orderId];
}

const SESSION_IDLE_TIMEOUT_MS = 2 * 60 * 60 * 1000; // 2 Hours inactivity timeout
let lastActivityTouchTs = 0;

function isSessionExpiredByInactivity() {
  if (typeof window === 'undefined') return false;
  try {
    const raw = localStorage.getItem('bfm_last_activity_at');
    if (!raw) return false;
    const lastTs = Number(raw);
    if (!isNaN(lastTs) && lastTs > 0 && (Date.now() - lastTs) > SESSION_IDLE_TIMEOUT_MS) {
      return true;
    }
  } catch (e) {}
  return false;
}

function touchSessionActivity(force = false) {
  if (typeof window === 'undefined') return;
  const now = Date.now();
  if (!force && (now - lastActivityTouchTs) < 15000) return;
  lastActivityTouchTs = now;
  try {
    localStorage.setItem('bfm_last_activity_at', String(now));
  } catch (e) {}
}

function clearExpiredAuthStorage() {
  if (typeof window === 'undefined') return;
  try {
    localStorage.removeItem('bfm_customer_user');
    localStorage.removeItem('bfm_customer_token');
    localStorage.removeItem('bfm_cached_customer_orders');
    localStorage.removeItem('bfm_admin_user');
    localStorage.removeItem('bfm_admin_token');
    localStorage.removeItem('bfm_last_activity_at');
  } catch (e) {}
}

// Sessions & Synchronous State Restorers (Prevents split-second flash of guest or stale states on reload)
function getInitialCustomerUser() {
  if (typeof window === 'undefined') return null;
  try {
    if (isSessionExpiredByInactivity()) {
      clearExpiredAuthStorage();
      return null;
    }
    const token = localStorage.getItem('bfm_customer_token');
    const saved = localStorage.getItem('bfm_customer_user');
    if (token && saved) {
      touchSessionActivity(true);
      return JSON.parse(saved);
    }
  } catch (e) {}
  return null;
}

function getInitialAdminUser() {
  if (typeof window === 'undefined') return null;
  try {
    if (isSessionExpiredByInactivity()) {
      clearExpiredAuthStorage();
      return null;
    }
    const token = localStorage.getItem('bfm_admin_token');
    const saved = localStorage.getItem('bfm_admin_user');
    if (token && saved) {
      touchSessionActivity(true);
      return JSON.parse(saved);
    }
  } catch (e) {}
  return null;
}

const defaultStoreSettings = {
  whatsapp_number: '9876543210',
  support_phone: '9876543210',
  store_location: 'Gundavadi, Rajkot, Gujarat (ગુંદાવડી, રાજકોટ)',
  delivery_notice: 'તાજા શાકભાજી: મોર્નિંગ ૭:૩૦-૧૦:૦૦ અને નાઇટ ૭:૦૦-૧૦:૦૦ ડિલિવરી',
  hub_name: 'Gundavadi Hub, Rajkot',
  hub_latitude: 22.2925,
  hub_longitude: 70.8035,
  delivery_base_km: 2.0,
  delivery_base_fee: 20.0,
  delivery_per_km_fee: 10.0,
  enable_free_delivery: true,
  free_delivery_min_order: 499.0,
  free_delivery_slabs: [
    { min_km: 0, max_km: 2, min_order: 199 },
    { min_km: 2.1, max_km: 5, min_order: 299 },
    { min_km: 5.1, max_km: 10, min_order: 399 }
  ],
  same_day_cutoff_time: '18:30',
  delivery_slots: [
    { id: 'slot_morning', name: 'Morning Slot (7:30 AM - 10:00 AM)', cutoff: '07:00', active: true },
    { id: 'slot_evening', name: 'Evening Slot (4:30 PM - 7:00 PM)', cutoff: '18:30', active: true }
  ],
  is_store_closed: false,
  store_closure_type: 'immediate',
  store_closed_reason: 'Closed for Market Holiday (માર્કેટ રજા હોવાથી સ્ટોર બંધ છે)',
  store_reopen_date: 'Tomorrow Morning Slot (7:30 AM)',
  closure_start_date: '',
  closure_end_date: '',
  allow_advance_orders: false,
  disabled_slots_today: [],
  disabled_slots_tomorrow: [],
  slot_date_overrides: [],
  otp_mode: 'demo',
  msg91_auth_key: '',
  msg91_widget_id: '',
  msg91_template_id: '',
  msg91_sender_id: 'BFMART',
  rajkot_areas: [
    'Gundavadi / Dhebar Road / Bhaktinagar',
    'Kalawad Road / Amin Marg / Tagor Road',
    'Mavdi / 150 Feet Ring Road / Nana Mava',
    'University Road / Raiya Road',
    'Sorathiyawadi / Kothariya Road',
    'Yagnik Road / Race Course',
    'Pedak Road / Morbi Road'
  ]
};

function getInitialStoreSettings() {
  if (typeof window === 'undefined') return { ...defaultStoreSettings };
  try {
    const saved = localStorage.getItem('bfm_store_settings');
    if (saved) return { ...defaultStoreSettings, ...JSON.parse(saved) };
  } catch (e) {}
  return { ...defaultStoreSettings };
}

function getInitialCustomerOrders() {
  if (typeof window === 'undefined') return [];
  try {
    const saved = localStorage.getItem('bfm_cached_customer_orders');
    if (saved) return JSON.parse(saved);
  } catch (e) {}
  return [];
}

function getInitialCategories() {
  if (typeof window === 'undefined') return [];
  try {
    const saved = localStorage.getItem('bfm_cached_categories');
    if (saved) return JSON.parse(saved);
  } catch (e) {}
  return [];
}

function getInitialProducts() {
  if (typeof window === 'undefined') return [];
  try {
    const saved = localStorage.getItem('bfm_cached_products');
    if (saved) return JSON.parse(saved);
  } catch (e) {}
  return [];
}

const currentUser = ref(getInitialCustomerUser());
const adminUser = ref(getInitialAdminUser());
const customerToken = ref(localStorage.getItem('bfm_customer_token') || '');
const adminToken = ref(localStorage.getItem('bfm_admin_token') || '');

// Store & Delivery Settings (Gundavadi, Rajkot Hub + Per-KM distance)
const storeSettings = ref(getInitialStoreSettings());

const settingsForm = ref({ ...storeSettings.value });
const settingsSaving = ref(false);

// Modals
const isKeyboardOpen = ref(false);
const isAuthModalOpen = ref(false);
const isProfileModalOpen = ref(false);
const isCartOpen = ref(false);
const isCheckoutModalOpen = ref(false);
const isProductModalOpen = ref(false);
const isCategoryModalOpen = ref(false);
const isPackingListOpen = ref(false);
const showPackingSummary = ref(false);
const toast = ref({
  show: false,
  message: '',
  title: 'Notification',
  type: 'info',
  timer: null
});
const appPopup = ref({
  isOpen: false,
  isConfirm: false,
  type: 'confirm',
  title: '',
  message: '',
  confirmText: 'Confirm',
  cancelText: 'Cancel',
  confirmColor: 'danger',
  onConfirm: null,
  onCancel: null
});
function getUserStorageKey(suffix, userId = currentUser.value?.id) {
  if (!userId) return null;
  return `bfm_${suffix}_u_${userId}`;
}

function getInitialSavedAddresses(userId = null) {
  if (typeof window === 'undefined') return [];
  try {
    const uid = userId || getInitialCustomerUser()?.id;
    const key = getUserStorageKey('saved_addresses', uid);
    if (!key) return [];
    const raw = localStorage.getItem(key);
    if (raw) {
      const parsed = JSON.parse(raw);
      if (Array.isArray(parsed)) return parsed;
    }
  } catch (e) {}
  return [];
}

function getInitialActiveAddressId(userId = null) {
  if (typeof window === 'undefined') return '';
  try {
    const uid = userId || getInitialCustomerUser()?.id;
    const key = getUserStorageKey('active_address_id', uid);
    if (!key) return '';
    return localStorage.getItem(key) || '';
  } catch (e) {}
  return '';
}

const toastMessage = ref('');
const locationLoading = ref(false);
const isLocationModalOpen = ref(false);
const isLocationMapExpanded = ref(false);
const mapSearchQuery = ref('');
const mapSearchResults = ref([]);
const mapSearching = ref(false);
const locationModalMode = ref('list'); // 'list' | 'form'
const savedAddresses = ref(getInitialSavedAddresses());
const activeAddressId = ref(getInitialActiveAddressId());
const editingAddressId = ref(null);
const addressDraft = ref({
  label: 'Home',
  receiverName: '',
  receiverPhone: '',
  houseFlat: '',
  streetRoad: '',
  landmark: '',
  latitude: '',
  longitude: ''
});
const orderSubmitting = ref(false);
const mobileSearchInput = ref(null);

// Customer Auth
const authStep = ref('phone');
const authPhone = ref('');
const authOtp = ref('');
const authReqId = ref('');
const authName = ref('');
const authPassword = ref('');
const authNewPassword = ref('');
const authLoading = ref(false);
const authError = ref('');
const devOtpHint = ref('');
const pendingItemToAdd = ref(null);
const pendingLocationAfterAuth = ref(false);

// Admin Auth
const adminAuthView = ref('login');
const adminLoginForm = ref({ login: '', password: '' });
const adminLoginLoading = ref(false);
const adminLoginError = ref('');
const adminTab = ref('orders');
const adminOrdersList = ref([]);
const adminStats = ref({ totalOrders: 0, totalRevenue: 0, totalCustomers: 0 });
const adminSelectedSlotFilter = ref('all');

// Admin Customers Directory State
const adminCustomersList = ref([]);
const adminCustomersSummary = ref({ total_customers: 0, customers_with_orders: 0, repeat_customers: 0, total_revenue: 0 });
const adminCustomerSearch = ref('');
const adminCustomersLoading = ref(false);
const adminSelectedCustomerForHistory = ref(null);
const isCustomerHistoryModalOpen = ref(false);

// MSG91 Test SMS & Key Visibility
const testSmsPhone = ref('');
const testSmsLoading = ref(false);
const testSmsMessage = ref('');
const showMsg91Key = ref(false);


// Customer Directory & History (Admin)
let customerSearchTimeout = null;
function debounceFetchCustomers() {
  clearTimeout(customerSearchTimeout);
  customerSearchTimeout = setTimeout(() => {
    fetchAdminCustomers();
  }, 350);
}

function viewCustomerOrders(customer) {
  adminSelectedCustomerForHistory.value = customer;
  isCustomerHistoryModalOpen.value = true;
}

async function fetchAdminCustomers() {
  if (!adminToken.value) return;
  adminCustomersLoading.value = true;
  try {
    const params = new URLSearchParams();
    if (adminCustomerSearch.value) {
      params.append('search', adminCustomerSearch.value);
    }
    const qs = params.toString() ? `?${params.toString()}` : '';
    const res = await fetch(`/api/admin/customers${qs}`, {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      }
    });
    if (!checkAdminAuth(res)) {
      adminCustomersLoading.value = false;
      return;
    }
    const data = await res.json();
    if (data.customers) {
      adminCustomersList.value = data.customers;
    }
    if (data.summary) {
      adminCustomersSummary.value = data.summary;
    }
  } catch (err) {
    console.error('Failed to fetch customers:', err);
  } finally {
    adminCustomersLoading.value = false;
  }
}

// MSG91 Test SMS Tool
async function sendTestSms() {
  if (!testSmsPhone.value || testSmsPhone.value.trim().length !== 10) {
    testSmsMessage.value = '⚠️ Please enter a valid 10-digit mobile number';
    return;
  }
  testSmsLoading.value = true;
  testSmsMessage.value = '';
  try {
    const res = await fetch('/api/admin/test-sms', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify({
        phone: testSmsPhone.value.trim(),
        auth_key: settingsForm.value.msg91_auth_key,
        template_id: settingsForm.value.msg91_template_id,
        sender_id: settingsForm.value.msg91_sender_id
      })
    });
    const data = await res.json();
    if (data.success) {
      testSmsMessage.value = '✅ ' + (data.message || 'Test SMS sent successfully via MSG91!');
      showToast('Test SMS sent successfully! Check phone.');
    } else {
      testSmsMessage.value = '❌ ' + (data.message || 'Failed to deliver test SMS.');
    }
  } catch (err) {
    testSmsMessage.value = '❌ Connection error while sending test SMS.';
  } finally {
    testSmsLoading.value = false;
  }
}

// Date Range & Advanced Order Filters
const adminFilterStartDate = ref('');
const adminFilterEndDate = ref('');
const adminFilterStatus = ref('all');
const adminOrderSearch = ref('');
const activeDatePreset = ref('all');
const adminOrdersSummary = ref({
  total_orders: 0,
  total_revenue: 0,
  pending_count: 0,
  packed_count: 0,
  out_for_delivery_count: 0,
  delivered_count: 0,
  cancelled_count: 0,
  edited_count: 0,
});

const datePresets = [
  { label: 'Today', days: 0 },
  { label: 'Yesterday', days: -1 },
  { label: 'Last 7 Days', days: 7 },
  { label: 'This Month', type: 'month' },
  { label: 'All Time', type: 'all' },
];

// Asia/Kolkata (IST, UTC+5:30) helper for precise local store timing
function getKolkataDate(d = new Date()) {
  try {
    const raw = (d instanceof Date && !isNaN(d.getTime())) ? d : new Date(d);
    const kolkataStr = raw.toLocaleString('en-US', { timeZone: 'Asia/Kolkata' });
    return new Date(kolkataStr);
  } catch (e) {
    return new Date(d);
  }
}

function applyDatePreset(preset) {
  activeDatePreset.value = preset.label;
  const now = getKolkataDate();
  const pad = (n) => String(n).padStart(2, '0');
  const formatYMD = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

  if (preset.type === 'all') {
    adminFilterStartDate.value = '';
    adminFilterEndDate.value = '';
  } else if (preset.days === 0) {
    const todayStr = formatYMD(now);
    adminFilterStartDate.value = todayStr;
    adminFilterEndDate.value = todayStr;
  } else if (preset.days === -1) {
    const y = getKolkataDate();
    y.setDate(y.getDate() - 1);
    const yStr = formatYMD(y);
    adminFilterStartDate.value = yStr;
    adminFilterEndDate.value = yStr;
  } else if (preset.days === 7) {
    const past = getKolkataDate();
    past.setDate(past.getDate() - 7);
    adminFilterStartDate.value = formatYMD(past);
    adminFilterEndDate.value = formatYMD(now);
  } else if (preset.type === 'month') {
    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
    adminFilterStartDate.value = formatYMD(firstDay);
    adminFilterEndDate.value = formatYMD(now);
  }
  fetchAdminOrders();
}

function resetOrderFilters() {
  adminFilterStartDate.value = '';
  adminFilterEndDate.value = '';
  adminFilterStatus.value = 'all';
  adminSelectedSlotFilter.value = 'all';
  adminOrderSearch.value = '';
  activeDatePreset.value = 'all';
  fetchAdminOrders();
}

let searchTimeout = null;
function debounceFetchOrders() {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    fetchAdminOrders();
  }, 350);
}

const adminChangePasswordForm = ref({ login: '9999999999', current: '', new: '', confirm: '' });
const adminChangePasswordLoading = ref(false);
const adminChangePasswordError = ref('');
const adminChangePasswordSuccess = ref('');

const adminForgotForm = ref({ phone: '9999999999', otp: '', new_password: '', otpSent: false, devOtp: '' });
const adminForgotLoading = ref(false);
const adminForgotError = ref('');
const adminForgotSuccess = ref('');

const isAdminChangePasswordOpen = ref(false);
const dashboardPasswordForm = ref({ current: '', new: '', confirm: '' });
const dashboardPasswordLoading = ref(false);
const dashboardPasswordError = ref('');

// Profile & Orders State
const profileTab = ref('orders');
const customerOrders = ref(getInitialCustomerOrders());
const changePasswordForm = ref({ current: '', new: '' });
const changePasswordError = ref('');

// Customer & Admin Edit Order State
const editingCustomerOrder = ref(null);
const isEditOrderModalOpen = ref(false);
const editingOrder = ref(null);
const editOrderItems = ref([]);
const editOrderAddress = ref('');
const editOrderSlot = ref('');
const editOrderSaving = ref(false);
const editOrderSelectedProductToAdd = ref(null);

const editOrderSubtotal = computed(() => {
  return editOrderItems.value.reduce((sum, it) => sum + (Number(it.price) * (Number(it.qty) || 1)), 0);
});

const editOrderDeliveryFee = computed(() => {
  if (!editingOrder.value) return 0;
  let km = 2.0;
  if (editingOrder.value.latitude && editingOrder.value.longitude) {
    km = Number(getDistanceFromHub(editingOrder.value.latitude, editingOrder.value.longitude));
  }
  const minForKm = getFreeDeliveryMinForKm(km);
  if (storeSettings.value.enable_free_delivery && editOrderSubtotal.value >= minForKm) {
    return 0;
  }
  if (editingOrder.value.latitude && editingOrder.value.longitude) {
    const base = Number(storeSettings.value.delivery_base_fee || storeSettings.value.base_delivery_fee || 20);
    const perKm = Number(storeSettings.value.delivery_per_km_fee || storeSettings.value.per_km_delivery_fee || 10);
    const baseKm = Number(storeSettings.value.delivery_base_km || 2.0);
    if (km <= baseKm) return Math.round(base);
    return Math.round(base + ((km - baseKm) * perKm));
  }
  return Number(editingOrder.value.delivery_fee) || 0;
});

const editOrderTotal = computed(() => {
  return editOrderSubtotal.value + editOrderDeliveryFee.value;
});

function getOrderItems(order) {
  if (!order || !order.items) return [];
  if (Array.isArray(order.items)) return order.items;
  try {
    return JSON.parse(order.items);
  } catch (e) {
    return [];
  }
}

// Filtered customer orders for dedicated My Orders page (Search + Status Tabs)
const filteredCustomerOrders = computed(() => {
  if (!Array.isArray(customerOrders.value)) return [];
  let list = customerOrders.value;

  if (customerOrdersStatusFilter.value === 'active') {
    list = list.filter(o => o.status === 'Pending' || o.status === 'Packed' || o.status === 'Out for Delivery');
  } else if (customerOrdersStatusFilter.value === 'delivered') {
    list = list.filter(o => o.status === 'Delivered');
  } else if (customerOrdersStatusFilter.value === 'cancelled') {
    list = list.filter(o => o.status === 'Cancelled');
  }

  // Date Filter
  if (customerOrdersDateFilter.value !== 'all') {
    const now = getKolkataDate();
    const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    list = list.filter(o => {
      if (!o.created_at) return false;
      const d = getKolkataDate(new Date(o.created_at));
      const dStr = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
      if (customerOrdersDateFilter.value === 'today') {
        return dStr === todayStr;
      }
      if (customerOrdersDateFilter.value === 'week') {
        const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
        return d >= weekAgo;
      }
      if (customerOrdersDateFilter.value === 'month') {
        return d.getFullYear() === now.getFullYear() && d.getMonth() === now.getMonth();
      }
      if (customerOrdersDateFilter.value === 'custom' && customerOrdersCustomDate.value) {
        return dStr === customerOrdersCustomDate.value;
      }
      return true;
    });
  }

  const q = customerOrdersSearch.value.trim().toLowerCase();
  if (q) {
    list = list.filter(o => {
      const codeMatch = String(o.order_code || '').toLowerCase().includes(q);
      const addressMatch = String(o.address || '').toLowerCase().includes(q);
      const slotMatch = String(o.slot || '').toLowerCase().includes(q);
      const payMatch = String(o.payment_method || '').toLowerCase().includes(q);
      const items = getOrderItems(o);
      const itemsMatch = items.some(it => String(it.name || '').toLowerCase().includes(q));
      return codeMatch || addressMatch || slotMatch || payMatch || itemsMatch;
    });
  }

  return list;
});

// Catalog Data
const searchQuery = ref('');
const selectedCategory = ref('all');
const quickFilter = ref('all'); // 'all' | 'fresh' | 'deals' | 'under50'
const cartBump = ref(false);
const adminSelectedCategoryFilter = ref('all');
const products = ref(getInitialProducts());
const categories = ref(getInitialCategories());
const adminCategoriesList = ref([]);
const adminProductsList = ref([]);

// Unit Selection Tracking on Product Cards
const selectedProductUnits = ref({});

// Cart
const rawSavedCart = JSON.parse(localStorage.getItem('bfm_cart') || '[]');
if (Array.isArray(rawSavedCart)) {
  rawSavedCart.forEach(c => {
    if (!c.cartKey && c.id) {
      c.cartKey = `${c.id}_${c.unit || '1 kg'}`;
    }
  });
}
const cart = ref(rawSavedCart);

// Checkout Form
const orderForm = ref({
  name: currentUser.value?.name || '',
  phone: currentUser.value?.phone || '',
  houseFlat: '',
  streetRoad: '',
  landmark: '',
  address: currentUser.value?.address || '',
  areaZone: '',
  latitude: currentUser.value?.latitude || '',
  longitude: currentUser.value?.longitude || '',
  slot: '',
  paymentMethod: 'Cash on Delivery'
});

// Admin Product Form State
const editingProductId = ref(null);
const productForm = ref({
  name: '',
  category_id: 'vegetables',
  unit: '1 kg',
  price: 35,
  original_price: 45,
  image: '',
  in_stock: true,
  is_fresh_today: true,
  unit_options: [
    { unit: '500 g', price: 20 },
    { unit: '1 kg', price: 35 }
  ]
});

// Admin Category Form State
const editingCategoryId = ref(null);
const categoryForm = ref({
  name: '',
  slug: '',
  icon: '🥬',
  image: '',
  is_active: true
});

// Computed Properties
const authStepTitle = computed(() => {
  switch (authStep.value) {
    case 'phone': return 'Welcome to Balaji Fresh Mart';
    case 'register_otp': return 'Verify OTP & Set Password';
    case 'login_password': return 'Welcome Back! Enter Password';
    case 'login_otp': return 'Login with Mobile OTP';
    case 'forgot_password': return 'Reset Your Password';
    default: return 'Customer Sign In';
  }
});

const authStepSubtitle = computed(() => {
  switch (authStep.value) {
    case 'phone': return 'Enter your 10-digit mobile number to order farm fresh vegetables.';
    case 'register_otp': return 'Enter the 4-digit code sent to your phone.';
    case 'login_password': return 'Enter your password to access your account.';
    case 'login_otp': return 'Enter the OTP received on your mobile.';
    case 'forgot_password': return 'Verify phone and set a fresh new password.';
    default: return '';
  }
});

const activeDeliverySlots = computed(() => {
  if (Array.isArray(storeSettings.value.delivery_slots) && storeSettings.value.delivery_slots.length > 0) {
    return storeSettings.value.delivery_slots.filter(s => s.active);
  }
  return [
    { id: 'slot_morning', name: 'Morning Slot (7:30 AM - 10:00 AM)', cutoff: '07:00', active: true },
    { id: 'slot_evening', name: 'Evening Slot (4:30 PM - 7:00 PM)', cutoff: '18:30', active: true }
  ];
});

const isTodayClosed = computed(() => {
  const now = getKolkataDate();
  const currentMinutes = now.getHours() * 60 + now.getMinutes();
  const cutoffStr = storeSettings.value.same_day_cutoff_time || '18:30';
  const [h, m] = cutoffStr.split(':').map(Number);
  const cutoffMinutes = (h || 18) * 60 + (m || 30);
  return currentMinutes >= cutoffMinutes;
});

const availableDeliveryOptions = computed(() => {
  const options = [];
  const now = getKolkataDate();
  
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const todayDateStr = `${now.getDate()} ${monthNames[now.getMonth()]}`;
  
  const tomorrow = getKolkataDate(now);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const tomorrowDateStr = `${tomorrow.getDate()} ${monthNames[tomorrow.getMonth()]}`;

  const dayAfterTomorrow = getKolkataDate(now);
  dayAfterTomorrow.setDate(dayAfterTomorrow.getDate() + 2);
  const dayAfterTomorrowDateStr = `${dayAfterTomorrow.getDate()} ${monthNames[dayAfterTomorrow.getMonth()]}`;

  const pad = n => String(n).padStart(2, '0');
  const todayYMD = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
  const tomorrowYMD = `${tomorrow.getFullYear()}-${pad(tomorrow.getMonth() + 1)}-${pad(tomorrow.getDate())}`;
  
  const currentMinutes = now.getHours() * 60 + now.getMinutes();

  const isClosed = storeSettings.value.is_store_closed;
  const closureType = storeSettings.value.store_closure_type || 'immediate';
  const allowAdvance = storeSettings.value.allow_advance_orders;
  const reopenDate = storeSettings.value.store_reopen_date || 'Next Reopening Day';

  const disabledToday = storeSettings.value.disabled_slots_today || [];
  const disabledTomorrow = storeSettings.value.disabled_slots_tomorrow || [];
  const dateOverrides = storeSettings.value.slot_date_overrides || [];

  const isSlotDisabledForDate = (dateYMD, slotName) => {
    return dateOverrides.some(ov => ov.date === dateYMD && (ov.slot_name === slotName || ov.slot === slotName));
  };

  // 1. Immediate close with NO advance booking allowed
  if (isClosed && closureType === 'immediate' && !allowAdvance) {
    return [];
  }

  // 2. Custom Date Range Closure (e.g. 2026-12-01 to 2026-12-04)
  if (isClosed && closureType === 'custom_range') {
    const startDate = storeSettings.value.closure_start_date || '';
    const endDate = storeSettings.value.closure_end_date || '';

    const isTodayInside = startDate && endDate && todayYMD >= startDate && todayYMD <= endDate;
    const isTomorrowInside = startDate && endDate && tomorrowYMD >= startDate && tomorrowYMD <= endDate;

    // Fully closed during this window if advance booking is not enabled
    if (!allowAdvance && (isTodayInside || isTomorrowInside)) {
      return [];
    }

    // Include today's slots if today is not closed
    if (!isTodayInside) {
      activeDeliverySlots.value.forEach(slot => {
        if (disabledToday.includes(slot.name) || isSlotDisabledForDate(todayYMD, slot.name)) return;
        let cutoffMinutes = 18 * 60 + 30;
        if (slot.cutoff) {
          const [h, m] = String(slot.cutoff).split(':').map(Number);
          cutoffMinutes = (h || 0) * 60 + (m || 0);
        }
        if (currentMinutes < cutoffMinutes) {
          options.push({
            label: `Today (${todayDateStr}) • ${slot.name}`,
            value: `Today (${todayDateStr}) - ${slot.name}`,
            isToday: true
          });
        }
      });
    }

    // Include tomorrow's slots if tomorrow is not closed
    if (!isTomorrowInside) {
      activeDeliverySlots.value.forEach(slot => {
        if (disabledTomorrow.includes(slot.name) || isSlotDisabledForDate(tomorrowYMD, slot.name)) return;
        options.push({
          label: `Tomorrow (${tomorrowDateStr}) • ${slot.name}`,
          value: `Tomorrow (${tomorrowDateStr}) - ${slot.name}`,
          isToday: false
        });
      });
    }

    // If advance orders allowed and today/tomorrow is closed, provide reopening slots
    if (allowAdvance && (isTodayInside || isTomorrowInside)) {
      activeDeliverySlots.value.forEach(slot => {
        options.push({
          label: `Reopening (${reopenDate}) • ${slot.name}`,
          value: `Reopening (${reopenDate}) - ${slot.name}`,
          isToday: false,
          isAdvance: true
        });
      });
    }

    return options;
  }

  // 3. Holiday / Closed for next 2+ days
  if (isClosed && closureType === 'holiday_advance') {
    if (allowAdvance) {
      activeDeliverySlots.value.forEach(slot => {
        options.push({
          label: `Reopening (${reopenDate}) • ${slot.name}`,
          value: `Reopening (${reopenDate}) - ${slot.name}`,
          isToday: false,
          isAdvance: true
        });
      });
    }
    return options;
  }

  // 4. Tomorrow Closed Only (Today is open, but tomorrow is holiday)
  if (isClosed && closureType === 'tomorrow_only') {
    // A. Include today's slots if before cutoff and not disabled
    activeDeliverySlots.value.forEach(slot => {
      if (disabledToday.includes(slot.name) || isSlotDisabledForDate(todayYMD, slot.name)) return;
      let cutoffMinutes = 18 * 60 + 30; // 6:30 PM default
      if (slot.cutoff) {
        const [h, m] = String(slot.cutoff).split(':').map(Number);
        cutoffMinutes = (h || 0) * 60 + (m || 0);
      }
      if (currentMinutes < cutoffMinutes) {
        options.push({
          label: `Today (${todayDateStr}) • ${slot.name}`,
          value: `Today (${todayDateStr}) - ${slot.name}`,
          isToday: true
        });
      }
    });

    // B. Skip Tomorrow! Offer Day After Tomorrow (or reopen date) for advance orders
    if (allowAdvance) {
      activeDeliverySlots.value.forEach(slot => {
        options.push({
          label: `Day After Tomorrow (${dayAfterTomorrowDateStr}) • ${slot.name}`,
          value: `Day After Tomorrow (${dayAfterTomorrowDateStr}) - ${slot.name}`,
          isToday: false,
          isAdvance: true
        });
      });
    }

    return options;
  }

  // 5. Normal Open Store: Same-Day (Today) & Next-Day (Tomorrow) with Day-Specific Slot Toggles
  activeDeliverySlots.value.forEach(slot => {
    // Check if slot is disabled for today
    if (disabledToday.includes(slot.name) || isSlotDisabledForDate(todayYMD, slot.name)) return;

    let cutoffMinutes = 18 * 60 + 30; // 6:30 PM default
    if (slot.cutoff) {
      const [h, m] = String(slot.cutoff).split(':').map(Number);
      cutoffMinutes = (h || 0) * 60 + (m || 0);
    } else {
      const lower = slot.name.toLowerCase();
      if (lower.includes('morning') || lower.includes('સવાર')) {
        cutoffMinutes = 7 * 60; // 7:00 AM
      } else {
        cutoffMinutes = 18 * 60 + 30; // 6:30 PM
      }
    }

    if (currentMinutes < cutoffMinutes) {
      options.push({
        label: `Today (${todayDateStr}) • ${slot.name}`,
        value: `Today (${todayDateStr}) - ${slot.name}`,
        isToday: true
      });
    }
  });

  // Tomorrow's slots (respects day-specific toggles, e.g. Morning Slot OFF)
  activeDeliverySlots.value.forEach(slot => {
    if (disabledTomorrow.includes(slot.name) || isSlotDisabledForDate(tomorrowYMD, slot.name)) return;

    options.push({
      label: `Tomorrow (${tomorrowDateStr}) • ${slot.name}`,
      value: `Tomorrow (${tomorrowDateStr}) - ${slot.name}`,
      isToday: false
    });
  });

  // If tomorrow slots were all disabled but advance is allowed, show Day After Tomorrow
  if (options.filter(o => !o.isToday).length === 0 && allowAdvance) {
    activeDeliverySlots.value.forEach(slot => {
      options.push({
        label: `Day After Tomorrow (${dayAfterTomorrowDateStr}) • ${slot.name}`,
        value: `Day After Tomorrow (${dayAfterTomorrowDateStr}) - ${slot.name}`,
        isToday: false,
        isAdvance: true
      });
    });
  }

  return options;
});

const filteredProducts = computed(() => {
  return products.value.filter(item => {
    const matchCategory = selectedCategory.value === 'all' || item.category_id === selectedCategory.value;
    const query = searchQuery.value.trim().toLowerCase();
    const matchSearch = !query || item.name.toLowerCase().includes(query) || (item.category_name && item.category_name.toLowerCase().includes(query));
    let matchQuick = true;
    if (quickFilter.value === 'fresh') {
      matchQuick = Boolean(item.is_fresh_today);
    } else if (quickFilter.value === 'deals') {
      matchQuick = Number(item.discount || 0) > 0 || (item.original_price && Number(item.original_price) > Number(item.price));
    } else if (quickFilter.value === 'under50') {
      matchQuick = Number(getSelectedUnitPrice(item)) <= 50;
    }
    return matchCategory && matchSearch && matchQuick;
  });
});

const filteredAdminProducts = computed(() => {
  if (adminSelectedCategoryFilter.value === 'all') {
    return adminProductsList.value;
  }
  return adminProductsList.value.filter(p => p.category_id === adminSelectedCategoryFilter.value);
});

const filteredAdminOrders = computed(() => {
  return adminOrdersList.value;
});

const filteredAdminOrdersWithCoords = computed(() => {
  return filteredAdminOrders.value.filter(o => o.latitude && o.longitude && o.status !== 'Delivered' && o.status !== 'Cancelled');
});

const cartTotalCount = computed(() => {
  return cart.value.reduce((sum, item) => sum + item.qty, 0);
});

const cartTotalPrice = computed(() => {
  return cart.value.reduce((sum, item) => sum + (item.price * item.qty), 0);
});

// Distance and Per-KM Delivery Fee Calculation
const customerDistanceKm = computed(() => {
  if (orderForm.value.latitude && orderForm.value.longitude) {
    const lat = parseFloat(orderForm.value.latitude);
    const lon = parseFloat(orderForm.value.longitude);
    return calculateHaversineDistance(storeSettings.value.hub_latitude, storeSettings.value.hub_longitude, lat, lon);
  }
  if (orderForm.value.areaZone) {
    if (orderForm.value.areaZone.includes('Gundavadi') || orderForm.value.areaZone.includes('Dhebar')) return 1.5;
    if (orderForm.value.areaZone.includes('Mavdi') || orderForm.value.areaZone.includes('150 Feet')) return 3.5;
    if (orderForm.value.areaZone.includes('Kalawad') || orderForm.value.areaZone.includes('Amin')) return 4.2;
    if (orderForm.value.areaZone.includes('University') || orderForm.value.areaZone.includes('Raiya')) return 5.5;
    return 3.0;
  }
  return 2.0;
});

// Distance-based Free Delivery Threshold Helper
function getFreeDeliveryMinForKm(km) {
  const slabs = storeSettings.value.free_delivery_slabs;
  if (Array.isArray(slabs) && slabs.length > 0) {
    const sorted = [...slabs].sort((a, b) => Number(a.max_km) - Number(b.max_km));
    for (const slab of sorted) {
      if (km <= Number(slab.max_km)) {
        return Number(slab.min_order);
      }
    }
  }
  return Number(storeSettings.value.free_delivery_min_order || 499);
}

const activeFreeDeliveryMinOrder = computed(() => {
  return getFreeDeliveryMinForKm(customerDistanceKm.value);
});

const activeSavedAddress = computed(() => {
  if (!Array.isArray(savedAddresses.value) || savedAddresses.value.length === 0) return null;
  return savedAddresses.value.find(a => a.id === activeAddressId.value) || savedAddresses.value[0] || null;
});

const hasSavedLocation = computed(() => {
  return Boolean(orderForm.value.latitude && orderForm.value.longitude);
});

const savedLocationLabel = computed(() => {
  if (activeSavedAddress.value) {
    const addrText = activeSavedAddress.value.houseFlat || activeSavedAddress.value.streetRoad || activeSavedAddress.value.address;
    return `${activeSavedAddress.value.label}: ${addrText}`;
  }
  if (orderForm.value.houseFlat && orderForm.value.streetRoad) {
    if (orderForm.value.houseFlat.trim().toLowerCase() === orderForm.value.streetRoad.trim().toLowerCase()) {
      return orderForm.value.houseFlat.trim();
    }
    return `${orderForm.value.houseFlat}, ${orderForm.value.streetRoad}`;
  }
  if (orderForm.value.streetRoad) {
    return orderForm.value.streetRoad;
  }
  if (orderForm.value.address) {
    return orderForm.value.address;
  }
  return storeSettings.value.hub_name || 'Gundavadi Hub, Rajkot';
});

const draftDistanceKm = computed(() => {
  if (addressDraft.value.latitude && addressDraft.value.longitude) {
    return calculateHaversineDistance(
      storeSettings.value.hub_latitude,
      storeSettings.value.hub_longitude,
      parseFloat(addressDraft.value.latitude),
      parseFloat(addressDraft.value.longitude)
    );
  }
  return customerDistanceKm.value;
});

const computedDeliveryFee = computed(() => {
  if (cartTotalPrice.value === 0) return 0;
  if (storeSettings.value.enable_free_delivery && cartTotalPrice.value >= activeFreeDeliveryMinOrder.value) {
    return 0;
  }
  const baseKm = storeSettings.value.delivery_base_km || 2.0;
  const baseFee = storeSettings.value.delivery_base_fee || 20.0;
  const perKmFee = storeSettings.value.delivery_per_km_fee || 10.0;

  const km = customerDistanceKm.value;
  if (km <= baseKm) {
    return Math.round(baseFee);
  }
  const extraKm = km - baseKm;
  return Math.round(baseFee + (extraKm * perKmFee));
});

const grandTotal = computed(() => {
  return cartTotalPrice.value + computedDeliveryFee.value;
});

const productsInStockCount = computed(() => {
  return adminProductsList.value.filter(p => p.in_stock).length;
});

const adminPendingOrdersCount = computed(() => {
  return adminOrdersSummary.value.pending_count || adminOrdersList.value.filter(o => o.status === 'Pending' || o.status === 'Packed').length;
});

const adminCancelledOrdersCount = computed(() => {
  return adminOrdersSummary.value.cancelled_count || adminOrdersList.value.filter(o => o.status === 'Cancelled').length;
});

const adminEditedOrdersCount = computed(() => {
  return adminOrdersSummary.value.edited_count || adminOrdersList.value.filter(o => o.is_edited).length;
});

const adminDeliveredOrdersCount = computed(() => {
  return adminOrdersSummary.value.delivered_count || adminOrdersList.value.filter(o => o.status === 'Delivered').length;
});

const expandedEditDiffs = ref({});

function toggleOrderEditDiff(orderId) {
  expandedEditDiffs.value = {
    ...expandedEditDiffs.value,
    [orderId]: !expandedEditDiffs.value[orderId]
  };
}

function filterOrdersByStatus(status) {
  adminTab.value = 'orders';
  adminFilterStatus.value = status;
  fetchAdminOrders();
}

function getItemsArray(items) {
  if (!items) return [];
  if (Array.isArray(items)) return items;
  try {
    return JSON.parse(items);
  } catch (e) {
    return [];
  }
}

// Summary of all vegetable weights for selected slot packing
const packingItemsSummary = computed(() => {
  const summary = {};
  filteredAdminOrders.value.forEach(order => {
    if (order.status === 'Pending' || order.status === 'Packed') {
      const items = getOrderItems(order);
      items.forEach(item => {
        const key = item.name + '_' + (item.unit || '1 unit');
        if (!summary[key]) {
          summary[key] = {
            name: item.name,
            unit: item.unit || 'units',
            totalQty: 0
          };
        }
        summary[key].totalQty += (Number(item.qty) || 1);
      });
    }
  });
  return summary;
});

// Comprehensive Product-wise Aggregation: Total KG + Packet Breakdown (e.g. 500g x 3, 1kg x 2 => 3.5 kg)
const productWiseAggregation = computed(() => {
  const map = {};
  filteredAdminOrders.value.forEach(order => {
    if (order.status === 'Pending' || order.status === 'Packed') {
      const items = getOrderItems(order);
      items.forEach(item => {
        const name = item.name;
        if (!map[name]) {
          map[name] = {
            name: name,
            image: item.image || getFallbackImage(name),
            packets: {},
            totalEstimatedKg: 0,
            orderCount: 0
          };
        }
        const unit = item.unit || '1 unit';
        if (!map[name].packets[unit]) {
          map[name].packets[unit] = 0;
        }
        const qty = Number(item.qty) || 1;
        map[name].packets[unit] += qty;
        map[name].orderCount++;

        // Calculate estimated weight in kg
        let weightInKg = 0;
        const uLower = unit.toLowerCase();
        if (uLower.includes('500') && uLower.includes('g')) weightInKg = 0.5 * qty;
        else if (uLower.includes('250') && uLower.includes('g')) weightInKg = 0.25 * qty;
        else if (uLower.includes('1') && uLower.includes('kg')) weightInKg = 1.0 * qty;
        else if (uLower.includes('2') && uLower.includes('kg')) weightInKg = 2.0 * qty;
        else if (uLower.includes('3') && uLower.includes('kg')) weightInKg = 3.0 * qty;
        else if (uLower.includes('5') && uLower.includes('kg')) weightInKg = 5.0 * qty;
        else weightInKg = 1.0 * qty;

        map[name].totalEstimatedKg += weightInKg;
      });
    }
  });
  return Object.values(map);
});

// Haversine Distance Formula
function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
  if (!lat1 || !lon1 || !lat2 || !lon2) return 2.0;
  const R = 6371; // Earth's radius in km
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a = 
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
    Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return Math.round((R * c) * 10) / 10;
}

function getDistanceFromHub(lat, lon) {
  return calculateHaversineDistance(
    storeSettings.value.hub_latitude,
    storeSettings.value.hub_longitude,
    parseFloat(lat),
    parseFloat(lon)
  );
}

// Open Multi-Stop Route on Google Maps from Gundavadi Hub
function openCombinedGoogleRoute() {
  const stops = filteredAdminOrdersWithCoords.value;
  if (stops.length === 0) {
    showToast('No orders with pinned GPS coordinates found.');
    return;
  }

  const hubCoords = `${storeSettings.value.hub_latitude},${storeSettings.value.hub_longitude}`;
  const destinations = stops.map(s => `${s.latitude},${s.longitude}`);
  const mapsUrl = `https://www.google.com/maps/dir/${hubCoords}/${destinations.join('/')}`;
  window.open(mapsUrl, '_blank');
}

// Mobile Keypad & Viewport Optimization (Prevents bottom nav overlap and broken layout when phone keyboard opens)
function setupKeyboardListeners() {
  if (typeof window === 'undefined') return;

  const isFormInputElement = (el) => {
    if (!el || !el.tagName) return false;
    const tag = el.tagName.toUpperCase();
    if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
    if (tag === 'INPUT') {
      const type = (el.getAttribute('type') || 'text').toLowerCase();
      return !['checkbox', 'radio', 'submit', 'button', 'reset', 'file', 'image'].includes(type);
    }
    return false;
  };

  window.addEventListener('focusin', (e) => {
    if (isFormInputElement(e.target)) {
      if (e.target !== mobileSearchInput.value && window.innerWidth < 768 && typeof e.target.scrollIntoView === 'function') {
        setTimeout(() => {
          try {
            e.target.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } catch (err) {}
        }, 280);
      }
    }
  });

  window.addEventListener('focusout', (e) => {
    if (isFormInputElement(e.target)) {
      setTimeout(() => {
        if (!isFormInputElement(document.activeElement)) {
          isKeyboardOpen.value = false;
        }
      }, 150);
    }
  });

  if (window.visualViewport) {
    const checkViewport = () => {
      const currentHeight = window.visualViewport.height;
      const heightDifference = window.innerHeight - currentHeight;
      if (heightDifference > 140 && window.innerWidth < 768) {
        isKeyboardOpen.value = true;
      } else {
        isKeyboardOpen.value = false;
      }
    };
    window.visualViewport.addEventListener('resize', checkViewport);
  }
}

function setupInactivitySessionMonitor() {
  if (typeof window === 'undefined') return;
  const checkInactivityLogout = () => {
    if ((currentUser.value || adminUser.value) && isSessionExpiredByInactivity()) {
      const hadCustomer = Boolean(currentUser.value);
      const hadAdmin = Boolean(adminUser.value);
      clearExpiredAuthStorage();
      if (hadCustomer) {
        currentUser.value = null;
        customerToken.value = '';
        customerOrders.value = [];
        savedAddresses.value = [];
        activeAddressId.value = '';
        clearOrderFormLocation();
      }
      if (hadAdmin) {
        adminUser.value = null;
        adminToken.value = '';
      }
      showToast('Session expired after 2 hours of inactivity. Please sign in again.');
    }
  };

  ['click', 'keydown', 'touchstart', 'scroll'].forEach(evt => {
    window.addEventListener(evt, () => {
      if (currentUser.value || adminUser.value) {
        touchSessionActivity(false);
      }
    }, { passive: true });
  });

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) checkInactivityLogout();
  });

  setInterval(checkInactivityLogout, 60000);
}

function clearOrderFormLocation() {
  orderForm.value.houseFlat = '';
  orderForm.value.streetRoad = '';
  orderForm.value.landmark = '';
  orderForm.value.address = '';
  orderForm.value.latitude = '';
  orderForm.value.longitude = '';
  orderForm.value.areaZone = '';
}

function seedUserSavedAddressIfEmpty(user) {
  if (!user) return;
  if (savedAddresses.value.length === 0 && orderForm.value.latitude && orderForm.value.longitude && (orderForm.value.address || orderForm.value.streetRoad)) {
    const seeded = {
      id: `addr_${Date.now()}`,
      label: 'Home',
      houseFlat: orderForm.value.houseFlat || orderForm.value.streetRoad || 'Home',
      streetRoad: orderForm.value.streetRoad || orderForm.value.address || '',
      landmark: orderForm.value.landmark || '',
      address: orderForm.value.address || orderForm.value.streetRoad,
      latitude: String(orderForm.value.latitude),
      longitude: String(orderForm.value.longitude)
    };
    savedAddresses.value.push(seeded);
    activeAddressId.value = seeded.id;
    persistSavedAddresses();
  }
}

// Lifecycle
onMounted(async () => {
  setupKeyboardListeners();
  setupInactivitySessionMonitor();
  const savedEditingOrder = localStorage.getItem('bfm_editing_order');
  if (savedEditingOrder) {
    try {
      editingCustomerOrder.value = JSON.parse(savedEditingOrder);
      if (editingCustomerOrder.value) {
        if (editingCustomerOrder.value.address) populateAddressFields(editingCustomerOrder.value.address);
        if (editingCustomerOrder.value.latitude) orderForm.value.latitude = editingCustomerOrder.value.latitude;
        if (editingCustomerOrder.value.longitude) orderForm.value.longitude = editingCustomerOrder.value.longitude;
        if (editingCustomerOrder.value.slot) orderForm.value.slot = editingCustomerOrder.value.slot;
        if (editingCustomerOrder.value.customer_name) orderForm.value.name = editingCustomerOrder.value.customer_name;
        if (editingCustomerOrder.value.phone) orderForm.value.phone = editingCustomerOrder.value.phone;
        if (editingCustomerOrder.value.payment_method) orderForm.value.paymentMethod = editingCustomerOrder.value.payment_method;
      }
    } catch (e) {}
  } else if (currentUser.value) {
    // Load saved address book / location for this logged-in user
    savedAddresses.value = getInitialSavedAddresses(currentUser.value.id);
    activeAddressId.value = getInitialActiveAddressId(currentUser.value.id);

    if (activeSavedAddress.value) {
      applyAddressToOrderForm(activeSavedAddress.value);
    } else {
      loadCustomerLocation();
    }

    if (!orderForm.value.name) orderForm.value.name = currentUser.value.name || '';
    if (!orderForm.value.phone) orderForm.value.phone = currentUser.value.phone || '';
    if (currentUser.value.latitude && !orderForm.value.latitude) {
      orderForm.value.latitude = String(currentUser.value.latitude);
    }
    if (currentUser.value.longitude && !orderForm.value.longitude) {
      orderForm.value.longitude = String(currentUser.value.longitude);
    }
    if (currentUser.value.address && !orderForm.value.address) {
      populateAddressFields(currentUser.value.address);
    } else if (orderForm.value.address && (!orderForm.value.houseFlat || !orderForm.value.streetRoad)) {
      populateAddressFields(orderForm.value.address);
    }

    seedUserSavedAddressIfEmpty(currentUser.value);

    // On first visit to Shop when logged in and NO location/address is saved yet, prompt Location Modal once
    if (currentRoute.value !== 'admin' && customerView.value === 'shop' && !hasSavedLocation.value && savedAddresses.value.length === 0) {
      try {
        if (!sessionStorage.getItem('bfm_location_prompted')) {
          sessionStorage.setItem('bfm_location_prompted', '1');
          setTimeout(() => {
            openLocationModal();
          }, 400);
        }
      } catch (e) {}
    }
  } else {
    // Guest user: do not load or prompt location until logged in
    savedAddresses.value = [];
    activeAddressId.value = '';
    clearOrderFormLocation();
  }

  // Pre-load customer & admin data immediately in background without awaiting settings/products
  if (currentUser.value && customerToken.value) {
    fetchCustomerOrders();
    fetchCustomerProfileSync();
  }

  if (currentRoute.value === 'admin' && adminUser.value && adminToken.value) {
    fetchAdminOrders();
    fetchAdminStats();
    fetchAdminCategories();
    fetchAdminProducts();
    fetchAdminCustomers();
  }

  // Fetch latest settings, categories, and products from server asynchronously
  Promise.allSettled([
    fetchSettings(),
    fetchCategories(),
    fetchProducts()
  ]).then(() => {
    if (availableDeliveryOptions.value.length > 0 && !orderForm.value.slot) {
      orderForm.value.slot = availableDeliveryOptions.value[0].value;
    }
  });


  // Handle browser back / forward buttons seamlessly
  if (typeof window !== 'undefined') {
    window.addEventListener('popstate', () => {
      const path = window.location.pathname;
      if (path === '/my-orders') {
        customerView.value = 'my_orders';
        if (currentUser.value) fetchCustomerOrders();
      } else if (path === '/cart') {
        customerView.value = 'cart';
      } else if (path === '/checkout') {
        customerView.value = 'checkout';
        setTimeout(() => initCheckoutMap(), 200);
      } else if (path === '/order-confirmed') {
        customerView.value = 'order_confirmed';
      } else if (path === '/location') {
        customerView.value = 'location';
        if (savedAddresses.value.length > 0) {
          locationModalMode.value = 'list';
        } else {
          openAddNewAddressForm(false);
        }
      } else if (path.startsWith('/admin')) {
        currentRoute.value = 'admin';
      } else {
        customerView.value = 'shop';
      }
    });

    if (customerView.value === 'checkout') {
      setTimeout(() => initCheckoutMap(), 350);
    } else if (customerView.value === 'location') {
      if (currentUser.value) {
        if (savedAddresses.value.length > 0) {
          locationModalMode.value = 'list';
        } else {
          openAddNewAddressForm(false);
        }
      } else {
        navigateCustomerView('shop', true);
      }
    }
  }

});

// Unit Selection Helpers
function getProductUnitOptions(item) {
  let opts = [];
  if (Array.isArray(item.unit_options) && item.unit_options.length > 0) {
    opts = [...item.unit_options];
  } else {
    opts = [{ unit: item.unit || '1 kg', price: item.price, original_price: item.original_price }];
  }

  // If cart contains this product with a specific unit (e.g. 2 kg), include it in the product's options
  if (cart.value && cart.value.length > 0) {
    const inCart = cart.value.filter(c => c.id === item.id || (c.name && item.name && c.name.toLowerCase().trim() === item.name.toLowerCase().trim()));
    inCart.forEach(c => {
      if (c.unit && !opts.some(o => o.unit.toLowerCase().replace(/\s+/g, '') === c.unit.toLowerCase().replace(/\s+/g, ''))) {
        opts.push({ unit: c.unit, price: c.price, original_price: c.original_price || null });
      }
    });
  }

  return opts;
}

function getSelectedUnit(item) {
  if (selectedProductUnits.value[item.id]) {
    return selectedProductUnits.value[item.id];
  }

  const opts = getProductUnitOptions(item);

  // If this product is in the basket, automatically select the unit in the basket!
  if (cart.value && cart.value.length > 0) {
    const cartItem = cart.value.find(c => c.id === item.id || (c.name && item.name && c.name.toLowerCase().trim() === item.name.toLowerCase().trim()));
    if (cartItem && cartItem.unit) {
      const matched = opts.find(u => u.unit === cartItem.unit || u.unit.toLowerCase().replace(/\s+/g, '') === cartItem.unit.toLowerCase().replace(/\s+/g, ''));
      if (matched) {
        selectedProductUnits.value[item.id] = matched;
        return matched;
      }
    }
  }

  return opts[0];
}

function selectProductUnit(productId, unitOpt) {
  selectedProductUnits.value[productId] = unitOpt;
}

function getSelectedUnitPrice(item) {
  return getSelectedUnit(item).price;
}

function getSelectedUnitOriginalPrice(item) {
  return getSelectedUnit(item).original_price || null;
}

// Cart Actions (Weight-Aware Composite Key)
function getCartItemKey(productId, unit) {
  return `${productId}_${unit}`;
}

function getCartItemQty(productId, unit) {
  const key = getCartItemKey(productId, unit);
  const found = cart.value.find(c => c.cartKey === key || (c.id === productId && c.unit === unit));
  return found ? (Number(found.qty) || 0) : 0;
}

let cartBumpTimer = null;
function triggerCartBump() {
  cartBump.value = false;
  setTimeout(() => {
    cartBump.value = true;
    clearTimeout(cartBumpTimer);
    cartBumpTimer = setTimeout(() => {
      cartBump.value = false;
    }, 450);
  }, 10);
}

function spawnFlyToCart(product, event) {
  if (typeof window === 'undefined' || !event || !event.currentTarget) return;
  try {
    const srcRect = event.currentTarget.getBoundingClientRect();
    const targetEl = document.getElementById('floating-cart-btn') || document.getElementById('header-cart-btn');
    if (!targetEl) return;
    const dstRect = targetEl.getBoundingClientRect();
    if (dstRect.width === 0 && dstRect.height === 0) return;

    const flyer = document.createElement('div');
    const imgUrl = product.image || getFallbackImage(product.name);
    flyer.style.cssText = `
      position: fixed;
      left: ${srcRect.left + srcRect.width / 2 - 18}px;
      top: ${srcRect.top + srcRect.height / 2 - 18}px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #059669 url('${imgUrl}') center/cover no-repeat;
      border: 2px solid #ffffff;
      box-shadow: 0 6px 18px rgba(5, 150, 105, 0.45);
      z-index: 9999;
      pointer-events: none;
      transition: transform 0.52s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.52s ease;
    `;
    document.body.appendChild(flyer);

    requestAnimationFrame(() => {
      const dx = (dstRect.left + dstRect.width / 2) - (srcRect.left + srcRect.width / 2);
      const dy = (dstRect.top + dstRect.height / 2) - (srcRect.top + srcRect.height / 2);
      flyer.style.transform = `translate3d(${dx}px, ${dy}px, 0) scale(0.35)`;
      flyer.style.opacity = '0.25';
    });

    setTimeout(() => {
      flyer.remove();
    }, 550);
  } catch (e) {}
}

function triggerOrderConfetti() {
  if (typeof window === 'undefined') return;
  try {
    const colors = ['#059669', '#10b981', '#f59e0b', '#fbbf24', '#34d399', '#ef4444'];
    for (let i = 0; i < 38; i++) {
      const piece = document.createElement('div');
      piece.className = 'bfm-confetti-piece';
      const size = 6 + Math.floor(Math.random() * 6);
      const left = Math.random() * 100;
      const tx = (Math.random() - 0.5) * 180;
      const rot = 360 + Math.random() * 540;
      const dur = (1.3 + Math.random() * 1.1).toFixed(2);
      const color = colors[i % colors.length];
      piece.style.cssText = `
        left: ${left}vw;
        width: ${size}px;
        height: ${Math.round(size * 1.4)}px;
        background-color: ${color};
        border-radius: ${i % 3 === 0 ? '50%' : '2px'};
        --tx: ${tx}px;
        --rot: ${rot}deg;
        --dur: ${dur}s;
      `;
      document.body.appendChild(piece);
      setTimeout(() => piece.remove(), 2600);
    }
  } catch (e) {}
}

function handleAddToCart(product, event = null) {
  if (!currentUser.value) {
    pendingItemToAdd.value = product;
    openAuthModal();
    showToast('Please login to add vegetables to your basket 📲');
    return;
  }

  if (!hasSavedLocation.value) {
    pendingItemToAdd.value = product;
    openLocationModal();
    showToast('Please set your delivery location first to check free delivery 📍');
    return;
  }

  const unitOpt = getSelectedUnit(product);
  const key = getCartItemKey(product.id, unitOpt.unit);
  const existing = cart.value.find(i => i.cartKey === key || (i.id === product.id && i.unit === unitOpt.unit));

  if (existing) {
    existing.qty++;
    existing.cartKey = key;
  } else {
    cart.value.push({
      cartKey: key,
      id: product.id,
      name: product.name,
      price: unitOpt.price,
      unit: unitOpt.unit,
      icon: product.icon,
      image: product.image,
      qty: 1
    });
  }
  saveCart();
  spawnFlyToCart(product, event);
  triggerCartBump();
  showToast(`${product.name.split('(')[0].trim()} (${unitOpt.unit}) added! 🧺`);
}

function increaseCartByKey(cartKey) {
  const item = cart.value.find(c => c.cartKey === cartKey);
  if (item) {
    item.qty++;
    saveCart();
  }
}

function decreaseSpecificCart(productId, unit) {
  const key = getCartItemKey(productId, unit);
  const index = cart.value.findIndex(i => i.cartKey === key || (i.id === productId && i.unit === unit));
  if (index !== -1) {
    if (cart.value[index].qty > 1) {
      cart.value[index].qty--;
    } else {
      cart.value.splice(index, 1);
      showToast('Item removed from basket');
    }
    saveCart();
  }
}

function decreaseCartByKey(cartKey) {
  const index = cart.value.findIndex(i => i.cartKey === cartKey);
  if (index !== -1) {
    if (cart.value[index].qty > 1) {
      cart.value[index].qty--;
    } else {
      cart.value.splice(index, 1);
      showToast('Item removed from basket');
    }
    saveCart();
  }
}

function clearFullCart() {
  if (cart.value.length === 0) return;
  showConfirmPopup({
    title: 'Clear Basket? (થેલી ખાલી કરવી?)',
    message: 'Are you sure you want to remove all vegetables from your shopping basket?',
    type: 'warning',
    confirmText: 'Yes, Clear Basket',
    cancelText: 'Keep Items',
    confirmColor: 'danger',
    onConfirm: () => {
      cart.value = [];
      saveCart();
      showToast('🛒 Basket has been completely cleared.');
    }
  });
}

function updateCartItemQty(cartKey, val) {
  const qty = parseInt(val, 10);
  const index = cart.value.findIndex(i => i.cartKey === cartKey);
  if (index !== -1) {
    if (isNaN(qty) || qty <= 0) {
      cart.value.splice(index, 1);
      showToast('Item removed from basket');
    } else {
      cart.value[index].qty = Math.min(qty, 99);
      showToast(`Updated to ${cart.value[index].qty} × ${cart.value[index].unit}`);
    }
    saveCart();
  }
}

function setCartItemQty(productId, unit, val) {
  const qty = parseInt(val, 10);
  const key = getCartItemKey(productId, unit);
  const index = cart.value.findIndex(i => i.cartKey === key || (i.id === productId && i.unit === unit));
  if (isNaN(qty) || qty <= 0) {
    if (index !== -1) {
      cart.value.splice(index, 1);
      showToast('Item removed from basket');
      saveCart();
    }
  } else {
    if (index !== -1) {
      cart.value[index].qty = Math.min(qty, 99);
      cart.value[index].cartKey = key;
    } else {
      const product = products.value.find(p => p.id === productId);
      if (product) {
        const unitOpt = getProductUnitOptions(product).find(u => u.unit === unit) || getSelectedUnit(product);
        cart.value.push({
          cartKey: key,
          id: product.id,
          name: product.name,
          price: unitOpt.price,
          unit: unitOpt.unit,
          icon: product.icon,
          image: product.image,
          qty: Math.min(qty, 99)
        });
      }
    }
    saveCart();
    showToast(`Updated quantity to ${Math.min(qty, 99)}`);
  }
}

function saveCart() {
  localStorage.setItem('bfm_cart', JSON.stringify(cart.value));
}

function navigateCustomerView(view, replace = false) {
  customerView.value = view;
  if (typeof window !== 'undefined') {
    try {
      localStorage.setItem('bfm_customer_view', view);
    } catch (e) {}

    let targetPath = '/';
    if (view === 'cart') targetPath = '/cart';
    else if (view === 'checkout') targetPath = '/checkout';
    else if (view === 'order_confirmed') targetPath = '/order-confirmed';
    else if (view === 'my_orders') targetPath = '/my-orders';
    else if (view === 'location') targetPath = '/location';

    if (window.location.pathname !== targetPath) {
      if (replace) {
        window.history.replaceState({ view }, '', targetPath);
      } else {
        window.history.pushState({ view }, '', targetPath);
      }
    }
  }

  window.scrollTo({ top: 0, behavior: 'smooth' });

  if (view === 'checkout') {
    if (currentUser.value) {
      if (!orderForm.value.name) orderForm.value.name = currentUser.value.name || '';
      if (!orderForm.value.phone) orderForm.value.phone = currentUser.value.phone || '';
      if (!orderForm.value.address && currentUser.value.address) {
        populateAddressFields(currentUser.value.address);
      } else if (orderForm.value.address && (!orderForm.value.houseFlat || !orderForm.value.streetRoad)) {
        populateAddressFields(orderForm.value.address);
      }
    }
    setTimeout(() => {
      initCheckoutMap();
    }, 200);
  } else if (view === 'my_orders') {
    if (currentUser.value) fetchCustomerOrders();
  }
}

function goToShop() {
  navigateCustomerView('shop');
}

function goToCart() {
  navigateCustomerView('cart');
}

function openCheckout() {
  goToCheckout();
}

function goToCheckout() {
  if (cart.value.length === 0) {
    showToast('Your cart is empty. Please add items to checkout.');
    goToShop();
    return;
  }
  // Auto-fill orderForm from current customer
  if (currentUser.value) {
    if (!orderForm.value.name) orderForm.value.name = currentUser.value.name || '';
    if (!orderForm.value.phone) orderForm.value.phone = currentUser.value.phone || '';
    if (!orderForm.value.address && currentUser.value.address) {
      populateAddressFields(currentUser.value.address);
    } else if (orderForm.value.address && (!orderForm.value.houseFlat || !orderForm.value.streetRoad)) {
      populateAddressFields(orderForm.value.address);
    }
    if (!orderForm.value.latitude && currentUser.value.latitude) orderForm.value.latitude = currentUser.value.latitude;
    if (!orderForm.value.longitude && currentUser.value.longitude) orderForm.value.longitude = currentUser.value.longitude;
  } else if (orderForm.value.address && (!orderForm.value.houseFlat || !orderForm.value.streetRoad)) {
    populateAddressFields(orderForm.value.address);
  }
  // Auto-fill delivery slot if available
  if (!orderForm.value.slot && availableDeliveryOptions.value.length > 0) {
    orderForm.value.slot = availableDeliveryOptions.value[0].value;
  }
  navigateCustomerView('checkout');
}

function goToOrderConfirmed(order) {
  if (order) {
    lastConfirmedOrder.value = order;
    try {
      localStorage.setItem('bfm_last_confirmed_order', JSON.stringify(order));
    } catch (e) {}
  }
  navigateCustomerView('order_confirmed');
  setTimeout(() => triggerOrderConfetti(), 120);
}

function openMyOrders() {
  goToMyOrders();
}

function goToMyOrders() {
  isProfileModalOpen.value = false;
  navigateCustomerView('my_orders');
}

function openPackingListModal() {
  isPackingListOpen.value = true;
}

function focusMobileSearch() {
  goToShop();
  setTimeout(() => {
    if (mobileSearchInput.value) {
      mobileSearchInput.value.scrollIntoView({ behavior: 'smooth', block: 'center' });
      mobileSearchInput.value.focus();
    }
  }, 100);
}

function handleAreaSelectionChange() {
  if (orderForm.value.areaZone && !orderForm.value.address.includes(orderForm.value.areaZone)) {
    orderForm.value.address = (orderForm.value.address ? orderForm.value.address + ', ' : '') + orderForm.value.areaZone;
  }
}

// Fallback images
function getFallbackImage(name) {
  const lower = (name || '').toLowerCase();
  if (lower.includes('tomato') || lower.includes('ટામેટા')) return 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('potato') || lower.includes('બટાકા')) return 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('onion') || lower.includes('ડુંગળી')) return 'https://images.unsplash.com/photo-1618512496248-a07fe83aa8cb?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('palak') || lower.includes('પાલક')) return 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('bhindi') || lower.includes('ભીંડા') || lower.includes('finger')) return 'https://images.unsplash.com/photo-1525607551316-4a8e16d1f9ba?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('capsicum') || lower.includes('કેપ્સીકમ')) return 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('orange') || lower.includes('સંતરા') || lower.includes('મોસંબી')) return 'https://images.unsplash.com/photo-1582281298055-e25b84a30b0b?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('apple') || lower.includes('સફરજન')) return 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('banana') || lower.includes('કેળા')) return 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=500&q=80';
  if (lower.includes('dadam') || lower.includes('દાડમ')) return 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=500&q=80';
  return 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=500&q=80';
}

function reorderItems(order) {
  const items = getOrderItems(order);
  if (!items || items.length === 0) return;

  items.forEach(item => {
    // 1. Match product in product catalog
    const product = products.value.find(p => p.id === item.id) 
      || products.value.find(p => p.name && item.name && p.name.toLowerCase().trim() === item.name.toLowerCase().trim());

    const prodId = product ? product.id : (item.id || Math.floor(Math.random() * 10000));
    const prodName = product ? product.name : item.name;
    const unitStr = item.unit || product?.unit || '1 kg';

    // 2. Find unit option & price
    const unitOpts = product ? getProductUnitOptions(product) : [];
    const matchedUnit = unitOpts.find(u => u.unit === unitStr || u.unit.toLowerCase().replace(/\s+/g, '') === unitStr.toLowerCase().replace(/\s+/g, '')) 
      || { unit: unitStr, price: Number(item.price) || (product ? Number(product.price) : 0) };

    // 3. Auto-select this weight option for the product card so the home page highlights it
    if (product) {
      selectedProductUnits.value[product.id] = matchedUnit;
    }

    // 4. Set cartKey and add/update item in cart
    const key = getCartItemKey(prodId, matchedUnit.unit);
    const existing = cart.value.find(c => c.cartKey === key || (c.id === prodId && c.unit === matchedUnit.unit));

    if (existing) {
      existing.qty = (Number(existing.qty) || 0) + (Number(item.qty) || 1);
      existing.cartKey = key;
    } else {
      cart.value.push({
        cartKey: key,
        id: prodId,
        name: prodName,
        price: Number(matchedUnit.price || item.price || (product ? product.price : 0)),
        unit: matchedUnit.unit,
        image: product?.image || item.image || getFallbackImage(prodName),
        qty: Number(item.qty) || 1
      });
    }
  });

  saveCart();
  goToCart();
  showToast(`🛒 ${items.length} items added to your basket from #${order.order_code}!`);
}

function isOrderCutoffPassed(order) {
  if (!order) return true;
  if (order.is_cutoff_passed !== undefined && order.is_cutoff_passed !== null) {
    return Boolean(order.is_cutoff_passed);
  }
  if (['Packed', 'Out for Delivery', 'Delivered', 'Cancelled'].includes(order.status)) {
    return true;
  }
  const slotText = String(order.slot || '');
  const slots = storeSettings.value.delivery_slots || [];
  let cutoff = '18:30';
  for (const s of slots) {
    if (s.name && slotText.toLowerCase().includes(s.name.toLowerCase())) {
      cutoff = s.cutoff || '18:30';
      break;
    }
    if (slotText.toLowerCase().includes('morning') && (s.name?.toLowerCase().includes('morning') || s.id?.includes('morning'))) {
      cutoff = s.cutoff || '07:00';
      break;
    }
    if (slotText.toLowerCase().includes('evening') && (s.name?.toLowerCase().includes('evening') || s.id?.includes('evening'))) {
      cutoff = s.cutoff || '18:30';
      break;
    }
  }

  const [cutoffH, cutoffM] = (cutoff || '18:30').split(':').map(Number);
  const now = getKolkataDate();
  const rawDate = order.created_at ? new Date(order.created_at) : new Date();
  const createdDate = getKolkataDate(rawDate);
  const orderDate = new Date(createdDate.getTime());

  if (slotText.toLowerCase().includes('day after')) {
    orderDate.setDate(orderDate.getDate() + 2);
  } else if (slotText.toLowerCase().includes('tomorrow')) {
    orderDate.setDate(orderDate.getDate() + 1);
  } else if (slotText.toLowerCase().includes('today')) {
    // Explicitly for Today, do not add day
  } else {
    // If slot label does not explicitly have Today/Tomorrow/Day After (e.g. plain "Morning Slot (7:30 AM - 10:00 AM)"),
    // check if order was placed past this slot's cutoff time on creation day.
    // e.g. Customer placed a Morning Slot order at 6:00 PM today -> target delivery is TOMORROW morning.
    const createdCutoff = new Date(createdDate.getFullYear(), createdDate.getMonth(), createdDate.getDate(), cutoffH || 18, cutoffM || 30, 0, 0);
    if (createdDate > createdCutoff) {
      orderDate.setDate(orderDate.getDate() + 1);
    }
  }

  orderDate.setHours(cutoffH || 18, cutoffM || 30, 0, 0);

  return now > orderDate;
}

function openEditOrderModal(order) {
  startEditingOrder(order);
}

function startEditingOrder(order) {
  if (!order) return;
  if (isOrderCutoffPassed(order)) {
    const phone = storeSettings.value.support_phone || '9876543210';
    showAlertPopup({
      title: 'Cutoff Closing Time Passed (સમય પૂરો થયો છે)',
      message: `Cutoff closing time for this slot has passed. Please contact Chandreshbhai at +91 ${phone} to modify this order.`,
      type: 'warning'
    });
    return;
  }

  editingCustomerOrder.value = JSON.parse(JSON.stringify(order));
  try {
    localStorage.setItem('bfm_editing_order', JSON.stringify(order));
  } catch (e) {}

  // Populate cart with existing items from this order so customer can edit inline
  const orderItems = getOrderItems(order);
  cart.value = orderItems.map(it => {
    const pMatch = products.value.find(p => p.id === it.id || (p.name && it.name && p.name.toLowerCase().trim() === it.name.toLowerCase().trim()));
    const prodId = it.id || pMatch?.id || Math.floor(Math.random() * 10000);
    const unitStr = it.unit || pMatch?.unit || '1 kg';
    if (pMatch) {
      const opts = getProductUnitOptions(pMatch);
      const matched = opts.find(u => u.unit === unitStr || u.unit.toLowerCase().replace(/\s+/g, '') === unitStr.toLowerCase().replace(/\s+/g, ''))
        || { unit: unitStr, price: Number(it.price) || (pMatch ? Number(pMatch.price) : 0) };
      selectedProductUnits.value[pMatch.id] = matched;
    }
    return {
      id: prodId,
      name: it.name,
      price: Number(it.price) || (pMatch ? Number(pMatch.price) : 0),
      unit: unitStr,
      image: it.image || pMatch?.image || getFallbackImage(it.name),
      qty: Number(it.qty) || 1,
      cartKey: getCartItemKey(prodId, unitStr)
    };
  });
  saveCart();

  // Populate delivery form with order's details
  if (order.address) populateAddressFields(order.address);
  if (order.latitude) orderForm.value.latitude = order.latitude;
  if (order.longitude) orderForm.value.longitude = order.longitude;
  if (order.slot) orderForm.value.slot = order.slot;
  if (order.customer_name) orderForm.value.name = order.customer_name;
  if (order.phone) orderForm.value.phone = order.phone;
  if (order.payment_method) orderForm.value.paymentMethod = order.payment_method;

  showToast(`✏️ Loaded Order #${order.order_code}. Adjust items or add more vegetables, then confirm!`, 'info', '✏️ Edit Order Active');
  goToCart();
}

function cancelOrderEditing() {
  const code = editingCustomerOrder.value?.order_code;
  showConfirmPopup({
    title: `Cancel Editing Order #${code || ''}?`,
    message: 'Are you sure you want to exit edit mode? Any changes you made to items will be discarded.',
    type: 'warning',
    confirmText: 'Discard Changes',
    cancelText: 'Keep Editing',
    confirmColor: 'danger',
    onConfirm: () => {
      editingCustomerOrder.value = null;
      try {
        localStorage.removeItem('bfm_editing_order');
      } catch (e) {}
      cart.value = [];
      saveCart();
      showToast(`Order editing for #${code || ''} cancelled.`);
      goToMyOrders();
    }
  });
}

function editOrderIncrementItem(idx) {
  if (editOrderItems.value[idx]) {
    editOrderItems.value[idx].qty = (Number(editOrderItems.value[idx].qty) || 1) + 1;
  }
}

function editOrderDecrementItem(idx) {
  if (editOrderItems.value[idx]) {
    const current = Number(editOrderItems.value[idx].qty) || 1;
    if (current > 1) {
      editOrderItems.value[idx].qty = current - 1;
    } else {
      editOrderRemoveItem(idx);
    }
  }

}

function editOrderRemoveItem(idx) {
  if (editOrderItems.value.length <= 1) {
    showToast('An order must have at least one item. To cancel the entire order, use the Cancel Order button.');
    return;
  }
  editOrderItems.value.splice(idx, 1);
}

function editOrderAddProduct(p) {
  if (!p) return;
  const existing = editOrderItems.value.find(it => it.id === p.id);
  if (existing) {
    existing.qty = (Number(existing.qty) || 1) + 1;
    showToast(`Increased quantity of ${p.name}!`);
  } else {
    editOrderItems.value.push({
      id: p.id,
      name: p.name,
      price: Number(p.price),
      unit: p.unit || '1 kg',
      image: p.image || getFallbackImage(p.name),
      qty: 1
    });
    showToast(`Added ${p.name} to order!`);
  }
}

async function saveOrderEdits() {
  if (!editingOrder.value) return;
  if (editOrderItems.value.length === 0) {
    showToast('Please add at least one item.');
    return;
  }
  editOrderSaving.value = true;
  try {
    const token = customerToken.value || adminToken.value;
    const res = await fetch(`/api/orders/${editingOrder.value.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify({
        items: editOrderItems.value,
        subtotal: editOrderSubtotal.value,
        delivery_fee: editOrderDeliveryFee.value,
        total_amount: editOrderTotal.value,
        address: editOrderAddress.value,
        slot: editOrderSlot.value
      })
    });
    const data = await res.json();
    editOrderSaving.value = false;
    if (data.success) {
      showToast(`🎉 Order #${editingOrder.value.order_code} updated successfully!`);
      isEditOrderModalOpen.value = false;
      await fetchCustomerOrders();
      if (adminToken.value) fetchAdminOrders();
    } else {
      showToast(data.message || 'Failed to update order.');
    }
  } catch (e) {
    editOrderSaving.value = false;
    showToast('Network error while updating order.');
  }
}

async function cancelCustomerOrder(order) {
  if (!order) return;
  if (isOrderCutoffPassed(order)) {
    const phone = storeSettings.value.support_phone || '9876543210';
    showAlertPopup({
      title: 'Cutoff Closing Time Passed (સમય પૂરો થયો છે)',
      message: `Cutoff closing time for this slot has passed. Please contact Chandreshbhai at +91 ${phone} directly to cancel or modify this order.`,
      type: 'warning'
    });
    return;
  }

  showConfirmPopup({
    title: `Cancel Order #${order.order_code}?`,
    message: 'Are you sure you want to cancel this order? This will cancel scheduled doorstep delivery and release your reserved fresh produce.',
    type: 'warning',
    confirmText: 'Yes, Cancel Order',
    cancelText: 'Keep Order',
    confirmColor: 'danger',
    onConfirm: async () => {
      try {
        const token = customerToken.value || adminToken.value;
        const res = await fetch(`/api/orders/${order.id}`, {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
          }
        });
        const data = await res.json();
        if (data.success) {
          showAlertPopup({
            title: 'Order Cancelled (ઓર્ડર રદ થયો)',
            message: `Order #${order.order_code} has been cancelled successfully.`,
            type: 'success'
          });
          await fetchCustomerOrders();
          if (adminToken.value) fetchAdminOrders();
        } else {
          showAlertPopup({
            title: 'Cancellation Failed',
            message: data.message || 'Failed to cancel order.',
            type: 'error'
          });
        }
      } catch (e) {
        showAlertPopup({
          title: 'Connection Error',
          message: 'Failed to cancel order. Please check your internet connection.',
          type: 'error'
        });
      }
    }
  });
}

function openProfileModal() {
  if (!currentUser.value) {
    openAuthModal();
    return;
  }
  isProfileModalOpen.value = true;
}

// Customer Auth Methods
function openAuthModal() {
  authStep.value = 'phone';
  authPhone.value = '';
  authOtp.value = '';
  authPassword.value = '';
  authNewPassword.value = '';
  authName.value = '';
  authError.value = '';
  devOtpHint.value = '';
  isAuthModalOpen.value = true;
}

async function handleCheckPhone() {
  authError.value = '';
  authLoading.value = true;
  try {
    const res = await fetch('/api/auth/check-phone', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: authPhone.value })
    });
    const data = await res.json();
    authLoading.value = false;

    if (data.exists) {
      authStep.value = 'login_password';
    } else {
      await triggerOtpSend();
      authStep.value = 'register_otp';
    }
  } catch (err) {
    authLoading.value = false;
    authError.value = 'ઇન્ટરનેટ કનેક્શન તપાસો.';
  }
}

async function triggerOtpSend() {
  authLoading.value = true;
  authError.value = '';
  try {
    const res = await fetch('/api/auth/send-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: authPhone.value })
    });
    const data = await res.json();
    authLoading.value = false;
    if (data.req_id) {
      authReqId.value = data.req_id;
    }
    const otpCode = data.dev_otp || data.otp;
    if (otpCode) {
      devOtpHint.value = String(otpCode);
      authOtp.value = String(otpCode);
      showToast(`Demo Mode: OTP is ${otpCode} (Auto-filled)`, 'info', '🔑 Demo Mode OTP');
    }
  } catch (err) {
    authLoading.value = false;
  }
}

async function handleRegisterWithOtp() {
  authError.value = '';
  const cleanOtp = String(authOtp.value || '').replace(/\D/g, '').slice(0, 4);
  authOtp.value = cleanOtp;
  if (!cleanOtp || cleanOtp.length !== 4) {
    authError.value = 'કૃપા કરીને 4-અંકનો સાચો OTP દાખલ કરો (Please enter 4-digit numeric OTP).';
    return;
  }
  authLoading.value = true;
  try {
    const res = await fetch('/api/auth/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        phone: authPhone.value,
        name: authName.value,
        password: authPassword.value,
        otp: authOtp.value,
        req_id: authReqId.value
      })
    });
    const data = await res.json();
    authLoading.value = false;

    if (data.success) {
      completeCustomerLogin(data.user, data.token);
    } else {
      authError.value = data.message || 'રજીસ્ટ્રેશન નિષ્ફળ.';
    }
  } catch (err) {
    authLoading.value = false;
    authError.value = 'વિગતો તપાસી ફરી પ્રયત્ન કરો.';
  }
}

async function handleLoginWithPassword() {
  authError.value = '';
  authLoading.value = true;
  try {
    const res = await fetch('/api/auth/login-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        phone: authPhone.value,
        password: authPassword.value
      })
    });
    const data = await res.json();
    authLoading.value = false;

    if (data.success) {
      completeCustomerLogin(data.user, data.token);
    } else {
      authError.value = data.message || 'ખોટો પાસવર્ડ.';
    }
  } catch (err) {
    authLoading.value = false;
    authError.value = 'લૉગિનમાં ક્ષતિ. ફરી પ્રયત્ન કરો.';
  }
}

async function handleSendLoginOtp() {
  await triggerOtpSend();
  authStep.value = 'login_otp';
}

async function handleLoginWithOtp() {
  authError.value = '';
  const cleanOtp = String(authOtp.value || '').replace(/\D/g, '').slice(0, 4);
  authOtp.value = cleanOtp;
  if (!cleanOtp || cleanOtp.length !== 4) {
    authError.value = 'કૃપા કરીને 4-અંકનો સાચો OTP દાખલ કરો (Please enter 4-digit numeric OTP).';
    return;
  }
  authLoading.value = true;
  try {
    const res = await fetch('/api/auth/login-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        phone: authPhone.value,
        otp: authOtp.value,
        req_id: authReqId.value
      })
    });
    const data = await res.json();
    authLoading.value = false;

    if (data.success) {
      completeCustomerLogin(data.user, data.token);
    } else {
      authError.value = data.message || 'ખોટો OTP.';
    }
  } catch (err) {
    authLoading.value = false;
    authError.value = 'OTP ચકાસણી નિષ્ફળ.';
  }
}

async function handleSendForgotOtp() {
  await triggerOtpSend();
  authStep.value = 'forgot_password';
}

async function handleResetPassword() {
  authError.value = '';
  const cleanOtp = String(authOtp.value || '').replace(/\D/g, '').slice(0, 4);
  authOtp.value = cleanOtp;
  if (!cleanOtp || cleanOtp.length !== 4) {
    authError.value = 'કૃપા કરીને 4-અંકનો સાચો OTP દાખલ કરો (Please enter 4-digit numeric OTP).';
    return;
  }
  authLoading.value = true;
  try {
    const res = await fetch('/api/auth/reset-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        phone: authPhone.value,
        otp: authOtp.value,
        new_password: authNewPassword.value,
        req_id: authReqId.value
      })
    });
    const data = await res.json();
    authLoading.value = false;

    if (data.success) {
      showToast('પાસવર્ડ બદલાઈ ગયો છે! નવા પાસવર્ડથી લૉગિન કરો.');
      authStep.value = 'login_password';
      authPassword.value = authNewPassword.value;
    } else {
      authError.value = data.message || 'પાસવર્ડ બદલવામાં ક્ષતિ.';
    }
  } catch (err) {
    authLoading.value = false;
    authError.value = 'ક્ષતિ આવી.';
  }
}

function completeCustomerLogin(user, token) {
  currentUser.value = user;
  customerToken.value = token;
  localStorage.setItem('bfm_customer_user', JSON.stringify(user));
  localStorage.setItem('bfm_customer_token', token);
  touchSessionActivity(true);
  isAuthModalOpen.value = false;
  showToast(`સ્વાગત છે, ${user.name}!`);

  // Load this specific user's saved addresses & location (Database first, then local fallback)
  clearOrderFormLocation();
  orderForm.value.name = user.name || '';
  orderForm.value.phone = user.phone || '';

  if (Array.isArray(user.saved_addresses) && user.saved_addresses.length > 0) {
    savedAddresses.value = user.saved_addresses;
    activeAddressId.value = user.active_address_id || user.saved_addresses[0].id || '';
    persistSavedAddresses(false);
  } else {
    savedAddresses.value = getInitialSavedAddresses(user.id);
    activeAddressId.value = getInitialActiveAddressId(user.id);
  }

  if (activeSavedAddress.value) {
    applyAddressToOrderForm(activeSavedAddress.value);
  } else {
    loadCustomerLocation();
    if (user.latitude && !orderForm.value.latitude) orderForm.value.latitude = String(user.latitude);
    if (user.longitude && !orderForm.value.longitude) orderForm.value.longitude = String(user.longitude);
    if (user.address && !orderForm.value.address) populateAddressFields(user.address);
    seedUserSavedAddressIfEmpty(user);
  }

  if (pendingLocationAfterAuth.value) {
    pendingLocationAfterAuth.value = false;
    setTimeout(() => openLocationModal(), 250);
  } else if (pendingItemToAdd.value) {
    if (!hasSavedLocation.value) {
      setTimeout(() => {
        openLocationModal();
        showToast('Please set your delivery location first to add items 📍');
      }, 250);
    } else {
      handleAddToCart(pendingItemToAdd.value);
      pendingItemToAdd.value = null;
    }
  }

  fetchCustomerOrders();
}

function handleCustomerLogout() {
  currentUser.value = null;
  customerToken.value = '';
  localStorage.removeItem('bfm_customer_user');
  localStorage.removeItem('bfm_customer_token');
  try {
    localStorage.removeItem('bfm_cached_customer_orders');
  } catch (e) {}
  customerOrders.value = [];
  savedAddresses.value = [];
  activeAddressId.value = '';
  clearOrderFormLocation();
  orderForm.value.name = '';
  orderForm.value.phone = '';
  isProfileModalOpen.value = false;
  showToast('સફળતાપૂર્વક લૉગ આઉટ થયા.');
}

async function handleChangePassword() {
  changePasswordError.value = '';
  try {
    const res = await fetch('/api/auth/change-password', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${customerToken.value}`
      },
      body: JSON.stringify({
        current_password: changePasswordForm.value.current,
        new_password: changePasswordForm.value.new
      })
    });
    const data = await res.json();
    if (data.success) {
      showToast('પાસવર્ડ અપડેટ થઈ ગયો!');
      changePasswordForm.value = { current: '', new: '' };
    } else {
      changePasswordError.value = data.message || 'પાસવર્ડ બદલવામાં ક્ષતિ.';
    }
  } catch (err) {
    changePasswordError.value = 'પાસવર્ડ અપડેટમાં ક્ષતિ.';
  }
}

// Map instance variables
let checkoutMapInstance = null;
let customerPinMarker = null;
let hubMarker = null;
let routePolyline = null;
let locationModalMapInstance = null;
let locationModalPinMarker = null;
let locationModalRoutePolyline = null;

function saveCustomerLocation() {
  if (typeof window === 'undefined' || !currentUser.value?.id) return;
  try {
    const payload = {
      latitude: orderForm.value.latitude || '',
      longitude: orderForm.value.longitude || '',
      houseFlat: orderForm.value.houseFlat || '',
      streetRoad: orderForm.value.streetRoad || '',
      landmark: orderForm.value.landmark || '',
      address: orderForm.value.address || '',
      areaZone: orderForm.value.areaZone || ''
    };
    const locKey = getUserStorageKey('saved_location', currentUser.value.id);
    if (locKey) localStorage.setItem(locKey, JSON.stringify(payload));
    currentUser.value.address = payload.address || currentUser.value.address;
    currentUser.value.latitude = payload.latitude || currentUser.value.latitude;
    currentUser.value.longitude = payload.longitude || currentUser.value.longitude;
    localStorage.setItem('bfm_customer_user', JSON.stringify(currentUser.value));
  } catch (e) {}
}

function persistSavedAddresses(syncToServer = true) {
  if (typeof window === 'undefined' || !currentUser.value?.id) return;
  try {
    const listKey = getUserStorageKey('saved_addresses', currentUser.value.id);
    const activeKey = getUserStorageKey('active_address_id', currentUser.value.id);
    if (listKey) localStorage.setItem(listKey, JSON.stringify(savedAddresses.value));
    if (activeKey) localStorage.setItem(activeKey, activeAddressId.value || '');
    currentUser.value.saved_addresses = savedAddresses.value;
    currentUser.value.active_address_id = activeAddressId.value || '';
    localStorage.setItem('bfm_customer_user', JSON.stringify(currentUser.value));
  } catch (e) {}

  if (syncToServer && customerToken.value) {
    syncSavedAddressesToServer();
  }
}

async function syncSavedAddressesToServer() {
  if (!customerToken.value || !currentUser.value) return;
  try {
    const res = await fetch('/api/auth/addresses', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${customerToken.value}`
      },
      body: JSON.stringify({
        saved_addresses: savedAddresses.value,
        active_address_id: activeAddressId.value || null
      })
    });
    const data = await res.json();
    if (data?.success && data.user) {
      currentUser.value = data.user;
      localStorage.setItem('bfm_customer_user', JSON.stringify(data.user));
    }
  } catch (e) {}
}

async function fetchCustomerProfileSync() {
  if (!customerToken.value || !currentUser.value) return;
  try {
    const res = await fetch('/api/auth/profile', {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${customerToken.value}`
      }
    });
    if (!res.ok) return;
    const data = await res.json();
    if (data?.user) {
      currentUser.value = data.user;
      localStorage.setItem('bfm_customer_user', JSON.stringify(data.user));
      if (Array.isArray(data.user.saved_addresses)) {
        savedAddresses.value = data.user.saved_addresses;
        activeAddressId.value = data.user.active_address_id || data.user.saved_addresses[0]?.id || '';
        persistSavedAddresses(false);
        if (activeSavedAddress.value && !editingCustomerOrder.value) {
          applyAddressToOrderForm(activeSavedAddress.value);
        } else if (savedAddresses.value.length === 0 && !editingCustomerOrder.value) {
          clearOrderFormLocation();
        }
      }
    }
  } catch (e) {}
}

function applyAddressToOrderForm(addr) {
  if (!addr) return;
  if (!orderForm.value.name && currentUser.value?.name) orderForm.value.name = currentUser.value.name;
  if (!orderForm.value.phone && currentUser.value?.phone) orderForm.value.phone = currentUser.value.phone;
  orderForm.value.houseFlat = addr.houseFlat || '';
  orderForm.value.streetRoad = addr.streetRoad || '';
  orderForm.value.landmark = addr.landmark || '';
  orderForm.value.latitude = addr.latitude ? String(addr.latitude) : '';
  orderForm.value.longitude = addr.longitude ? String(addr.longitude) : '';
  orderForm.value.address = addr.address || '';
  if (!orderForm.value.address && (orderForm.value.houseFlat || orderForm.value.streetRoad)) {
    syncFullAddress();
  } else {
    saveCustomerLocation();
  }
  if (customerPinMarker && addr.latitude && addr.longitude) {
    customerPinMarker.setLatLng([parseFloat(addr.latitude), parseFloat(addr.longitude)]);
  }
  if (checkoutMapInstance && addr.latitude && addr.longitude) {
    checkoutMapInstance.setView([parseFloat(addr.latitude), parseFloat(addr.longitude)], 15);
  }
}

function selectSavedAddress(addr) {
  if (!addr) return;
  activeAddressId.value = addr.id;
  persistSavedAddresses();
  applyAddressToOrderForm(addr);
  closeLocationModal();
  showToast(`📍 Delivering to ${addr.label} (${customerDistanceKm.value} km) • Free delivery on ₹${activeFreeDeliveryMinOrder.value}+`);
  if (pendingItemToAdd.value) {
    const item = pendingItemToAdd.value;
    pendingItemToAdd.value = null;
    handleAddToCart(item);
  }
}

function openAddNewAddressForm(useCurrentGps = false) {
  editingAddressId.value = null;
  mapSearchQuery.value = '';
  mapSearchResults.value = [];
  isLocationMapExpanded.value = false;
  addressDraft.value = {
    label: savedAddresses.value.some(a => a.label === 'Home') ? 'Office' : 'Home',
    receiverName: '',
    receiverPhone: '',
    houseFlat: '',
    streetRoad: '',
    landmark: '',
    latitude: '',
    longitude: ''
  };
  locationModalMode.value = 'form';
  setTimeout(() => {
    initLocationModalMap();
    if (useCurrentGps) {
      detectDraftGpsLocation();
    }
  }, 180);
}

function openEditSavedAddress(addr) {
  if (!addr) return;
  editingAddressId.value = addr.id;
  addressDraft.value = {
    label: addr.label || 'Home',
    receiverName: addr.receiverName || '',
    receiverPhone: addr.receiverPhone || '',
    houseFlat: addr.houseFlat || '',
    streetRoad: addr.streetRoad || '',
    landmark: addr.landmark || '',
    latitude: addr.latitude ? String(addr.latitude) : '',
    longitude: addr.longitude ? String(addr.longitude) : ''
  };
  locationModalMode.value = 'form';
  setTimeout(() => {
    initLocationModalMap();
  }, 180);
}

function deleteSavedAddress(addrId) {
  savedAddresses.value = savedAddresses.value.filter(a => a.id !== addrId);
  if (savedAddresses.value.length === 0) {
    activeAddressId.value = '';
    clearOrderFormLocation();
    try {
      const locKey = getUserStorageKey('saved_location', currentUser.value?.id);
      if (locKey) localStorage.removeItem(locKey);
      if (currentUser.value) {
        currentUser.value.address = '';
        currentUser.value.latitude = '';
        currentUser.value.longitude = '';
        localStorage.setItem('bfm_customer_user', JSON.stringify(currentUser.value));
      }
    } catch (e) {}
  } else if (activeAddressId.value === addrId) {
    activeAddressId.value = savedAddresses.value[0]?.id || '';
    if (activeSavedAddress.value) {
      applyAddressToOrderForm(activeSavedAddress.value);
    }
  }
  persistSavedAddresses();
  showToast('Address removed.');
}

async function updateDraftMapLocation(lat, lng) {
  addressDraft.value.latitude = String(lat);
  addressDraft.value.longitude = String(lng);

  const hubLat = parseFloat(storeSettings.value.hub_latitude) || 22.2925;
  const hubLng = parseFloat(storeSettings.value.hub_longitude) || 70.8035;

  if (locationModalRoutePolyline) {
    locationModalRoutePolyline.setLatLngs([[hubLat, hubLng], [lat, lng]]);
  }

  locationLoading.value = true;
  try {
    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
      headers: { 'Accept-Language': 'en,gu' }
    });
    const data = await response.json();
    locationLoading.value = false;

    if (data && data.address) {
      const road = data.address.road || data.address.suburb || data.address.neighbourhood || '';
      const suburb = data.address.suburb || data.address.residential || '';
      const parts = [road, suburb].filter(Boolean);
      addressDraft.value.streetRoad = parts.length > 0 ? parts.join(', ') : (data.display_name.split(',')[0] || '');
    }
  } catch (err) {
    locationLoading.value = false;
  }
}

function setDraftPinOnMap(lat, lng) {
  if (!locationModalMapInstance || typeof window === 'undefined' || !window.L) return;
  const hubLat = parseFloat(storeSettings.value.hub_latitude) || 22.2925;
  const hubLng = parseFloat(storeSettings.value.hub_longitude) || 70.8035;
  const hubCoords = [hubLat, hubLng];

  if (!locationModalPinMarker) {
    const pinIcon = window.L.divIcon({
      className: 'customer-pin',
      html: '<div style="background-color:#dc2626;color:white;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(220,38,38,0.5);border:2px solid white;font-size:16px;">📍</div>',
      iconSize: [32, 32],
      iconAnchor: [16, 32]
    });
    locationModalPinMarker = window.L.marker([lat, lng], {
      icon: pinIcon,
      draggable: true
    }).addTo(locationModalMapInstance);
    locationModalPinMarker.on('dragend', (e) => {
      const pos = e.target.getLatLng();
      updateDraftMapLocation(pos.lat, pos.lng);
    });
  } else {
    locationModalPinMarker.setLatLng([lat, lng]);
  }

  if (!locationModalRoutePolyline) {
    locationModalRoutePolyline = window.L.polyline([hubCoords, [lat, lng]], {
      color: '#059669',
      weight: 3,
      dashArray: '6, 8',
      opacity: 0.85
    }).addTo(locationModalMapInstance);
  } else {
    locationModalRoutePolyline.setLatLngs([hubCoords, [lat, lng]]);
  }
}

function detectDraftGpsLocation() {
  if (!navigator.geolocation) {
    showToast('તમારું બ્રાઉઝર જીપીએસ સપોર્ટ કરતું નથી.');
    return;
  }

  locationLoading.value = true;
  navigator.geolocation.getCurrentPosition(
    async (position) => {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      setDraftPinOnMap(lat, lon);
      if (locationModalMapInstance) {
        locationModalMapInstance.setView([lat, lon], 16);
      }
      await updateDraftMapLocation(lat, lon);
      showToast(`📍 GPS detected (${draftDistanceKm.value} km from Gundavadi Hub)`);
    },
    () => {
      locationLoading.value = false;
      showToast('Could not access GPS. Please tap your location on the map.');
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
  );
}

function loadCustomerLocation() {
  if (typeof window === 'undefined' || !currentUser.value?.id) return;
  try {
    const locKey = getUserStorageKey('saved_location', currentUser.value.id);
    const raw = locKey ? localStorage.getItem(locKey) : null;
    if (!raw) return;
    const saved = JSON.parse(raw);
    if (saved.latitude) orderForm.value.latitude = String(saved.latitude);
    if (saved.longitude) orderForm.value.longitude = String(saved.longitude);
    if (saved.houseFlat) orderForm.value.houseFlat = saved.houseFlat;
    if (saved.streetRoad) orderForm.value.streetRoad = saved.streetRoad;
    if (saved.landmark) orderForm.value.landmark = saved.landmark;
    if (saved.address) orderForm.value.address = saved.address;
    if (saved.areaZone) orderForm.value.areaZone = saved.areaZone;
  } catch (e) {}
}

function openLocationModal() {
  if (!currentUser.value) {
    pendingLocationAfterAuth.value = true;
    openAuthModal();
    showToast('Please sign in first to set your delivery location 📍');
    return;
  }
  if (customerView.value !== 'location') {
    previousCustomerView.value = customerView.value || 'shop';
  }
  navigateCustomerView('location');
  if (savedAddresses.value.length > 0) {
    locationModalMode.value = 'list';
  } else {
    openAddNewAddressForm(false);
  }
}

function closeLocationModal() {
  isLocationModalOpen.value = false;
  isLocationMapExpanded.value = false;
  mapSearchQuery.value = '';
  mapSearchResults.value = [];
  if (locationModalMapInstance) {
    locationModalMapInstance.remove();
    locationModalMapInstance = null;
    locationModalPinMarker = null;
    locationModalRoutePolyline = null;
  }
  const backView = (previousCustomerView.value && previousCustomerView.value !== 'location') ? previousCustomerView.value : 'shop';
  navigateCustomerView(backView);
}

const RAJKOT_POPULAR_PLACES = [
  { name: 'Indira Circle, 150 Feet Ring Road', lat: 22.2889, lon: 70.7731, road: 'Indira Circle, 150 Feet Ring Road' },
  { name: 'KKV Hall, Kalawad Road', lat: 22.2856, lon: 70.7745, road: 'KKV Hall, Kalawad Road' },
  { name: 'Crystal Mall, Kalawad Road', lat: 22.2804, lon: 70.7662, road: 'Crystal Mall, Kalawad Road' },
  { name: '150 Feet Ring Road', lat: 22.2775, lon: 70.7748, road: '150 Feet Ring Road' },
  { name: 'Kalawad Road', lat: 22.2832, lon: 70.7705, road: 'Kalawad Road' },
  { name: 'University Road', lat: 22.2905, lon: 70.7642, road: 'University Road' },
  { name: 'Mavdi Chowkdi / Mavdi Main Road', lat: 22.2615, lon: 70.7852, road: 'Mavdi' },
  { name: 'Nana Mava Circle / 150 Feet Ring Road', lat: 22.2708, lon: 70.7755, road: 'Nana Mava' },
  { name: 'Amin Marg', lat: 22.2854, lon: 70.7856, road: 'Amin Marg' },
  { name: 'Yagnik Road', lat: 22.2932, lon: 70.7938, road: 'Dr. Yagnik Road' },
  { name: 'Race Course / Ring Road', lat: 22.3016, lon: 70.7885, road: 'Race Course' },
  { name: 'Raiya Circle / 150 Feet Ring Road', lat: 22.3019, lon: 70.7728, road: 'Raiya Circle' },
  { name: 'Raiya Road', lat: 22.2988, lon: 70.7794, road: 'Raiya Road' },
  { name: 'Sadhu Vaswani Road', lat: 22.2945, lon: 70.7618, road: 'Sadhu Vaswani Road' },
  { name: 'Bhaktinagar Circle / Station Plot', lat: 22.2825, lon: 70.7998, road: 'Bhaktinagar' },
  { name: 'Gondal Road / Gondal Chowkdi', lat: 22.2682, lon: 70.7994, road: 'Gondal Road' },
  { name: 'Dhebar Road / Bus Stand', lat: 22.2896, lon: 70.8024, road: 'Dhebar Road' },
  { name: 'Gundavadi Main Market', lat: 22.2925, lon: 70.8035, road: 'Gundavadi' },
  { name: 'Trikon Baug', lat: 22.2974, lon: 70.8012, road: 'Trikon Baug' },
  { name: 'Astron Chowk / Tagore Road', lat: 22.2882, lon: 70.7924, road: 'Astron Chowk, Tagore Road' },
  { name: 'Kotecha Chowk, Kalawad Road', lat: 22.2885, lon: 70.7824, road: 'Kotecha Chowk' },
  { name: 'Balaji Hall, 150 Feet Ring Road', lat: 22.2662, lon: 70.7745, road: 'Balaji Hall, 150 Feet Ring Road' },
  { name: 'Panchayat Nagar Chowk', lat: 22.2912, lon: 70.7778, road: 'Panchayat Nagar' },
  { name: 'Jagnath Plot', lat: 22.2915, lon: 70.7918, road: 'Jagnath Plot' },
  { name: 'Sorathiyawadi Circle', lat: 22.2808, lon: 70.8115, road: 'Sorathiyawadi' },
  { name: 'Kothariya Road', lat: 22.2712, lon: 70.8152, road: 'Kothariya Road' },
  { name: 'Pedak Road', lat: 22.3095, lon: 70.8224, road: 'Pedak Road' },
  { name: 'Sant Kabir Road', lat: 22.3038, lon: 70.8165, road: 'Sant Kabir Road' },
  { name: 'Morbi Road / Green Land Chowkdi', lat: 22.3182, lon: 70.8265, road: 'Morbi Road' },
  { name: 'Madhapar Chowkdi', lat: 22.3235, lon: 70.7685, road: 'Madhapar Chowkdi' },
  { name: 'Punit Nagar, 150 Feet Ring Road', lat: 22.2548, lon: 70.7795, road: 'Punit Nagar' },
  { name: 'Mota Mava, Kalawad Road', lat: 22.2695, lon: 70.7455, road: 'Mota Mava' }
];

let mapSearchTimer = null;
function debounceMapSearch() {
  clearTimeout(mapSearchTimer);
  const q = (mapSearchQuery.value || '').trim();
  if (q.length < 2) {
    mapSearchResults.value = [];
    return;
  }

  // 1. Instant local Rajkot popular areas match (0ms)
  const qLower = q.toLowerCase();
  const localMatches = RAJKOT_POPULAR_PLACES
    .filter(p => p.name.toLowerCase().includes(qLower) || p.road.toLowerCase().includes(qLower))
    .slice(0, 4)
    .map(p => ({
      lat: p.lat,
      lon: p.lon,
      display_name: `${p.name}, Rajkot, Gujarat`,
      roadName: p.road,
      isLocal: true
    }));

  mapSearchResults.value = localMatches;

  // 2. Query ArcGIS World Geocoder (finds apartments, societies, street numbers, landmarks in Rajkot)
  mapSearchTimer = setTimeout(async () => {
    mapSearching.value = true;
    try {
      const searchQ = qLower.includes('rajkot') ? q : `${q}, Rajkot`;
      const arcUrl = `https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/suggest?text=${encodeURIComponent(searchQ)}&location=70.8035,22.2925&searchExtent=70.65,22.18,70.95,22.42&countryCode=IND&maxSuggestions=6&f=json`;
      const res = await fetch(arcUrl);
      const data = await res.json();
      const suggestions = Array.isArray(data?.suggestions) ? data.suggestions : [];

      const arcMatches = suggestions.map(s => {
        const cleanParts = String(s.text || '').split(',').map(p => p.trim()).filter(p => p && p !== 'IND' && p !== 'Gujarat');
        return {
          display_name: s.text,
          magicKey: s.magicKey,
          roadName: cleanParts.slice(0, 2).join(', '),
          isArcGis: true
        };
      });

      if (arcMatches.length > 0) {
        mapSearchResults.value = [...arcMatches, ...localMatches].slice(0, 7);
      } else {
        // Fallback to OpenStreetMap Photon API
        const photonRes = await fetch(`https://photon.komoot.io/api/?q=${encodeURIComponent(searchQ)}&lat=22.2925&lon=70.8035&limit=5`);
        const photonData = await photonRes.json();
        const features = Array.isArray(photonData?.features) ? photonData.features : [];
        const remoteMatches = features
          .filter(f => f.geometry && Array.isArray(f.geometry.coordinates))
          .map(f => {
            const [lon, lat] = f.geometry.coordinates;
            const props = f.properties || {};
            const parts = [...new Set([props.name, props.street, props.district || props.locality, props.city || 'Rajkot'].filter(Boolean))];
            return {
              lat,
              lon,
              display_name: parts.join(', '),
              roadName: [props.name, props.street, props.district || props.locality].filter(Boolean).slice(0, 2).join(', ')
            };
          });
        mapSearchResults.value = [...localMatches, ...remoteMatches].slice(0, 6);
      }
    } catch (e) {
      mapSearchResults.value = localMatches;
    } finally {
      mapSearching.value = false;
    }
  }, 220);
}

async function selectMapSearchResult(place) {
  let lat = parseFloat(place.lat);
  let lon = parseFloat(place.lon);

  if ((isNaN(lat) || isNaN(lon)) && place.magicKey) {
    mapSearching.value = true;
    try {
      const resolveUrl = `https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/findAddressCandidates?SingleLine=${encodeURIComponent(place.display_name)}&magicKey=${encodeURIComponent(place.magicKey)}&maxLocations=1&f=json`;
      const res = await fetch(resolveUrl);
      const data = await res.json();
      const cand = data?.candidates?.[0];
      if (cand?.location) {
        lat = parseFloat(cand.location.y);
        lon = parseFloat(cand.location.x);
      }
    } catch (e) {
    } finally {
      mapSearching.value = false;
    }
  }

  if (isNaN(lat) || isNaN(lon)) {
    showToast('Could not locate this spot. Please tap directly on the map.');
    return;
  }

  mapSearchResults.value = [];
  mapSearchQuery.value = place.display_name.split(',').slice(0, 2).join(', ');

  addressDraft.value.latitude = String(lat);
  addressDraft.value.longitude = String(lon);
  addressDraft.value.streetRoad = place.roadName || place.display_name.split(',').slice(0, 2).join(', ');

  setDraftPinOnMap(lat, lon);
  if (locationModalMapInstance) {
    locationModalMapInstance.setView([lat, lon], 17);
  }
  showToast(`📍 Pinned (${draftDistanceKm.value} km from Gundavadi Hub)`);
}

function toggleLocationMapExpanded() {
  const currentZoom = locationModalMapInstance ? locationModalMapInstance.getZoom() : 14;
  const currentCenter = locationModalMapInstance ? locationModalMapInstance.getCenter() : null;
  isLocationMapExpanded.value = !isLocationMapExpanded.value;
  setTimeout(() => {
    initLocationModalMap();
    if (locationModalMapInstance && currentCenter) {
      locationModalMapInstance.setView(currentCenter, currentZoom, { animate: false });
    }
  }, 60);
}

function initLocationModalMap() {
  if (typeof window === 'undefined' || !window.L) return;
  const container = document.getElementById('location-picker-map');
  if (!container) return;

  const hubLat = parseFloat(storeSettings.value.hub_latitude) || 22.2925;
  const hubLng = parseFloat(storeSettings.value.hub_longitude) || 70.8035;
  const hubCoords = [hubLat, hubLng];

  const hasDraftCoords = Boolean(addressDraft.value.latitude && addressDraft.value.longitude);
  const currentLat = hasDraftCoords ? parseFloat(addressDraft.value.latitude) : hubLat;
  const currentLng = hasDraftCoords ? parseFloat(addressDraft.value.longitude) : hubLng;

  if (locationModalMapInstance) {
    locationModalMapInstance.remove();
    locationModalMapInstance = null;
    locationModalPinMarker = null;
    locationModalRoutePolyline = null;
  }

  locationModalMapInstance = window.L.map('location-picker-map', {
    zoomControl: true,
    scrollWheelZoom: false
  }).setView([currentLat, currentLng], 14);

  window.L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    subdomains: ['0', '1', '2', '3'],
    maxZoom: 20,
    attribution: '© Google Maps'
  }).addTo(locationModalMapInstance);

  const hubIcon = window.L.divIcon({
    className: 'hub-pin',
    html: '<div style="background-color:#059669;color:white;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.3);border:2px solid white;font-size:15px;">🏪</div>',
    iconSize: [30, 30],
    iconAnchor: [15, 15]
  });

  window.L.marker(hubCoords, { icon: hubIcon })
    .addTo(locationModalMapInstance)
    .bindPopup('<b>Balaji Fresh Mart</b><br>Gundavadi Hub, Rajkot');

  if (hasDraftCoords) {
    setDraftPinOnMap(currentLat, currentLng);
  }

  locationModalMapInstance.on('click', (e) => {
    setDraftPinOnMap(e.latlng.lat, e.latlng.lng);
    updateDraftMapLocation(e.latlng.lat, e.latlng.lng);
  });

  setTimeout(() => {
    if (locationModalMapInstance) locationModalMapInstance.invalidateSize();
  }, 220);
}

function saveLocationFromModal() {
  if (!addressDraft.value.latitude || !addressDraft.value.longitude) {
    showAlertPopup({
      title: 'Pin Location Required (મેપ પર લોકેશન પસંદ કરો)',
      message: 'Please tap "Use Current GPS" or tap your area on the map to pin your delivery location.',
      type: 'warning'
    });
    return;
  }
  if (!addressDraft.value.houseFlat || !addressDraft.value.houseFlat.trim()) {
    showAlertPopup({
      title: 'Flat / House No. Required (મકાન / ફ્લેટ નં.)',
      message: 'Please enter Flat / House No. / Building name.',
      type: 'warning'
    });
    return;
  }
  if (!addressDraft.value.streetRoad || !addressDraft.value.streetRoad.trim()) {
    showAlertPopup({
      title: 'Society / Street Required (સોસાયટી / શેરી)',
      message: 'Please enter Society / Street / Road name.',
      type: 'warning'
    });
    return;
  }

  const parts = [addressDraft.value.houseFlat.trim(), addressDraft.value.streetRoad.trim()];
  if (addressDraft.value.landmark && addressDraft.value.landmark.trim()) {
    parts.push(`Landmark: ${addressDraft.value.landmark.trim()}`);
  }
  parts.push('Rajkot');

  const newEntry = {
    id: editingAddressId.value || `addr_${Date.now()}`,
    label: addressDraft.value.label || 'Home',
    houseFlat: addressDraft.value.houseFlat.trim(),
    streetRoad: addressDraft.value.streetRoad.trim(),
    landmark: (addressDraft.value.landmark || '').trim(),
    address: parts.join(', '),
    latitude: String(addressDraft.value.latitude),
    longitude: String(addressDraft.value.longitude)
  };

  if (editingAddressId.value) {
    const idx = savedAddresses.value.findIndex(a => a.id === editingAddressId.value);
    if (idx !== -1) savedAddresses.value[idx] = newEntry;
  } else {
    savedAddresses.value.push(newEntry);
  }

  activeAddressId.value = newEntry.id;
  persistSavedAddresses();
  applyAddressToOrderForm(newEntry);
  closeLocationModal();
  showToast(`📍 ${newEntry.label} saved (${customerDistanceKm.value} km) • Free delivery on ₹${activeFreeDeliveryMinOrder.value}+`);
  if (pendingItemToAdd.value) {
    const item = pendingItemToAdd.value;
    pendingItemToAdd.value = null;
    handleAddToCart(item);
  }
}

function addFreeDeliverySlab() {
  if (!Array.isArray(settingsForm.value.free_delivery_slabs)) {
    settingsForm.value.free_delivery_slabs = [];
  }
  const last = settingsForm.value.free_delivery_slabs[settingsForm.value.free_delivery_slabs.length - 1];
  const nextMin = last ? Number((Number(last.max_km) + 0.1).toFixed(1)) : 0;
  const nextMax = last ? Number(last.max_km) + 5 : 5;
  settingsForm.value.free_delivery_slabs.push({
    min_km: nextMin,
    max_km: nextMax,
    min_order: last ? Number(last.min_order) + 100 : 299
  });
}

function removeFreeDeliverySlab(idx) {
  if (Array.isArray(settingsForm.value.free_delivery_slabs)) {
    settingsForm.value.free_delivery_slabs.splice(idx, 1);
  }
}

function syncFullAddress() {
  const parts = [];
  if (orderForm.value.houseFlat && orderForm.value.houseFlat.trim()) {
    parts.push(orderForm.value.houseFlat.trim());
  }
  if (orderForm.value.streetRoad && orderForm.value.streetRoad.trim()) {
    parts.push(orderForm.value.streetRoad.trim());
  }
  if (orderForm.value.landmark && orderForm.value.landmark.trim()) {
    parts.push(`Landmark: ${orderForm.value.landmark.trim()}`);
  }
  parts.push('Rajkot');
  orderForm.value.address = parts.join(', ');
  saveCustomerLocation();
}

function populateAddressFields(rawAddress) {
  if (!rawAddress || typeof rawAddress !== 'string') return;
  const raw = rawAddress.trim();
  orderForm.value.address = raw;

  const rawParts = raw.split(',').map(s => s.trim()).filter(Boolean);
  if (rawParts.length === 0) return;

  let landmarkVal = '';
  const filteredParts = [];

  for (const part of rawParts) {
    if (/^landmark:\s*/i.test(part)) {
      landmarkVal = part.replace(/^landmark:\s*/i, '').trim();
    } else if (part.toLowerCase() === 'rajkot' || /^\d{6}$/.test(part)) {
      // trailing city or pincode
    } else {
      filteredParts.push(part);
    }
  }

  orderForm.value.landmark = landmarkVal;

  if (filteredParts.length >= 2) {
    orderForm.value.houseFlat = filteredParts[0];
    orderForm.value.streetRoad = filteredParts.slice(1).join(', ');
  } else if (filteredParts.length === 1) {
    orderForm.value.houseFlat = filteredParts[0];
    orderForm.value.streetRoad = filteredParts[0];
  } else {
    orderForm.value.houseFlat = rawParts[0] || '';
    orderForm.value.streetRoad = rawParts[1] || rawParts[0] || '';
  }
}

function initCheckoutMap() {
  if (typeof window === 'undefined' || !window.L) return;
  const container = document.getElementById('checkout-leaflet-map');
  if (!container) return;

  const hubLat = parseFloat(storeSettings.value.hub_latitude) || 22.2925;
  const hubLng = parseFloat(storeSettings.value.hub_longitude) || 70.8035;
  const hubCoords = [hubLat, hubLng];

  let currentLat = parseFloat(orderForm.value.latitude) || hubLat;
  let currentLng = parseFloat(orderForm.value.longitude) || hubLng;

  if (checkoutMapInstance) {
    checkoutMapInstance.remove();
    checkoutMapInstance = null;
  }

  checkoutMapInstance = window.L.map('checkout-leaflet-map', {
    zoomControl: true,
    scrollWheelZoom: false
  }).setView([currentLat, currentLng], 14);

  window.L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    subdomains: ['0', '1', '2', '3'],
    maxZoom: 20,
    attribution: '© Google Maps'
  }).addTo(checkoutMapInstance);

  // Gundavadi Hub Icon
  const hubIcon = window.L.divIcon({
    className: 'hub-pin',
    html: '<div style="background-color:#059669;color:white;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.3);border:2px solid white;font-size:16px;">🏪</div>',
    iconSize: [32, 32],
    iconAnchor: [16, 16]
  });

  hubMarker = window.L.marker(hubCoords, { icon: hubIcon })
    .addTo(checkoutMapInstance)
    .bindPopup('<b>Balaji Fresh Mart</b><br>Chandreshbhai (ટામેટા વાળા)<br>Gundavadi Main Hub, Rajkot');

  // Customer Pin Icon
  const pinIcon = window.L.divIcon({
    className: 'customer-pin',
    html: '<div style="background-color:#dc2626;color:white;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(220,38,38,0.5);border:2px solid white;font-size:18px;">📍</div>',
    iconSize: [34, 34],
    iconAnchor: [17, 34]
  });

  customerPinMarker = window.L.marker([currentLat, currentLng], {
    icon: pinIcon,
    draggable: true
  }).addTo(checkoutMapInstance);

  // Polyline Route from Gundavadi
  routePolyline = window.L.polyline([hubCoords, [currentLat, currentLng]], {
    color: '#059669',
    weight: 3.5,
    dashArray: '6, 8',
    opacity: 0.85
  }).addTo(checkoutMapInstance);

  // Map click & pin drag events
  customerPinMarker.on('dragend', (e) => {
    const pos = e.target.getLatLng();
    updateMapLocation(pos.lat, pos.lng);
  });

  checkoutMapInstance.on('click', (e) => {
    customerPinMarker.setLatLng(e.latlng);
    updateMapLocation(e.latlng.lat, e.latlng.lng);
  });

  setTimeout(() => {
    if (checkoutMapInstance) {
      checkoutMapInstance.invalidateSize();
    }
  }, 250);
}

async function updateMapLocation(lat, lng) {
  orderForm.value.latitude = String(lat);
  orderForm.value.longitude = String(lng);

  const hubLat = parseFloat(storeSettings.value.hub_latitude) || 22.2925;
  const hubLng = parseFloat(storeSettings.value.hub_longitude) || 70.8035;

  if (routePolyline) {
    routePolyline.setLatLngs([[hubLat, hubLng], [lat, lng]]);
  }
  if (locationModalRoutePolyline) {
    locationModalRoutePolyline.setLatLngs([[hubLat, hubLng], [lat, lng]]);
  }

  locationLoading.value = true;
  try {
    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
      headers: { 'Accept-Language': 'en,gu' }
    });
    const data = await response.json();
    locationLoading.value = false;

    if (data && data.address) {
      const road = data.address.road || data.address.suburb || data.address.neighbourhood || '';
      const suburb = data.address.suburb || data.address.residential || '';
      const parts = [road, suburb].filter(Boolean);
      orderForm.value.streetRoad = parts.length > 0 ? parts.join(', ') : (data.display_name.split(',')[0] || '');

      syncFullAddress();
      saveCustomerLocation();
      showToast(`📍 Location pinned (${customerDistanceKm.value} km from Gundavadi Hub)`);
    } else {
      syncFullAddress();
      saveCustomerLocation();
    }
  } catch (err) {
    locationLoading.value = false;
    syncFullAddress();
    saveCustomerLocation();
  }
}

// GPS Location with Reverse Geocode & Exact Lat/Lng
function detectLocationFree() {
  if (!navigator.geolocation) {
    showToast('તમારું બ્રાઉઝર જીપીએસ સપોર્ટ કરતું નથી.');
    return;
  }

  locationLoading.value = true;
  navigator.geolocation.getCurrentPosition(
    async (position) => {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      if (customerPinMarker) {
        customerPinMarker.setLatLng([lat, lon]);
      }
      if (checkoutMapInstance) {
        checkoutMapInstance.setView([lat, lon], 16);
      }
      if (locationModalPinMarker) {
        locationModalPinMarker.setLatLng([lat, lon]);
      }
      if (locationModalMapInstance) {
        locationModalMapInstance.setView([lat, lon], 16);
      }
      await updateMapLocation(lat, lon);
    },
    (err) => {
      locationLoading.value = false;
      showToast('Could not access GPS. Please tap your location on the map.');
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
  );
}

// Order Submission
async function submitOrder() {
  // 1. Validate Map Location (Required)
  if (!orderForm.value.latitude || !orderForm.value.longitude) {
    showAlertPopup({
      title: 'Map Location Required (મેપ લોકેશન જરૂરી છે)',
      message: 'કૃપા કરીને મેપ પર તમારું ડિલિવરી સ્થળ સિલેક્ટ કરો અથવા "Auto Detect GPS" બટન દબાવો જેથી ડિલિવરી બોય તમારા સરનામે પહોંચી શકે.',
      type: 'warning'
    });
    const mapEl = document.getElementById('checkout-leaflet-map');
    if (mapEl) {
      mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    return;
  }

  // 2. Validate Flat / House No / Building (Required)
  if (!orderForm.value.houseFlat || !orderForm.value.houseFlat.trim()) {
    showAlertPopup({
      title: 'Flat / House No. Required (મકાન / ફ્લેટ નં.)',
      message: 'કૃપા કરીને તમારો ફ્લેટ અથવા મકાન નંબર દાખલ કરો (Flat / House No. / Building).',
      type: 'warning'
    });
    return;
  }

  // 3. Validate Society / Street / Road (Required)
  if (!orderForm.value.streetRoad || !orderForm.value.streetRoad.trim()) {
    showAlertPopup({
      title: 'Society / Street Required (સોસાયટી / શેરી / રોડ)',
      message: 'કૃપા કરીને તમારી સોસાયટી અથવા શેરી/રોડનું નામ દાખલ કરો (Society / Street / Road).',
      type: 'warning'
    });
    return;
  }

  // 4. Ensure Full Address is synced & validated
  syncFullAddress();
  saveCustomerLocation();
  if (!editingCustomerOrder.value && orderForm.value.address && orderForm.value.latitude && orderForm.value.longitude) {
    const normStr = (s) => String(s || '').trim().toLowerCase();
    const alreadySaved = savedAddresses.value.find(
      a => normStr(a.address) === normStr(orderForm.value.address)
        || (normStr(a.houseFlat) === normStr(orderForm.value.houseFlat) && normStr(a.streetRoad) === normStr(orderForm.value.streetRoad))
    );
    if (alreadySaved) {
      if (activeAddressId.value !== alreadySaved.id) {
        activeAddressId.value = alreadySaved.id;
        persistSavedAddresses();
      }
    } else {
      const autoSaved = {
        id: `addr_${Date.now()}`,
        label: savedAddresses.value.length === 0 ? 'Home' : 'Other',
        houseFlat: (orderForm.value.houseFlat || '').trim(),
        streetRoad: (orderForm.value.streetRoad || '').trim(),
        landmark: (orderForm.value.landmark || '').trim(),
        address: orderForm.value.address,
        latitude: String(orderForm.value.latitude),
        longitude: String(orderForm.value.longitude)
      };
      savedAddresses.value.push(autoSaved);
      activeAddressId.value = autoSaved.id;
      persistSavedAddresses();
    }
  }
  if (!orderForm.value.address || !orderForm.value.address.trim()) {
    showAlertPopup({
      title: 'Address Required (સરનામું જરૂરી છે)',
      message: 'કૃપા કરીને પૂરું ડિલિવરી સરનામું દાખલ કરો.',
      type: 'warning'
    });
    return;
  }

  // 5. Validate Name & Phone
  if (!orderForm.value.name || !orderForm.value.name.trim()) {
    showAlertPopup({
      title: 'Name Required (નામ જરૂરી છે)',
      message: 'કૃપા કરીને તમારું પૂરું નામ દાખલ કરો.',
      type: 'warning'
    });
    return;
  }

  const cleanPhone = (orderForm.value.phone || '').replace(/\D/g, '');
  if (cleanPhone.length !== 10) {
    showAlertPopup({
      title: 'Valid Mobile Number Required',
      message: 'કૃપા કરીને ૧૦ અંકનો સાચો મોબાઈલ નંબર દાખલ કરો.',
      type: 'warning'
    });
    return;
  }

  orderSubmitting.value = true;

  const itemsPayload = cart.value.map(c => ({ id: c.id, name: c.name, qty: c.qty, price: c.price, unit: c.unit, image: c.image }));

  // 1. If modifying an existing customer order (Inline Edit without modal)
  if (editingCustomerOrder.value) {
    const editPayload = {
      items: itemsPayload,
      subtotal: cartTotalPrice.value,
      delivery_fee: computedDeliveryFee.value,
      total_amount: grandTotal.value,
      address: orderForm.value.address,
      latitude: orderForm.value.latitude || null,
      longitude: orderForm.value.longitude || null,
      slot: orderForm.value.slot,
      payment_method: orderForm.value.paymentMethod
    };

    try {
      const headers = { 'Content-Type': 'application/json' };
      if (customerToken.value) {
        headers['Authorization'] = `Bearer ${customerToken.value}`;
      }

      const res = await fetch(`/api/orders/${editingCustomerOrder.value.id}`, {
        method: 'PUT',
        headers,
        body: JSON.stringify(editPayload)
      });
      const data = await res.json();
      orderSubmitting.value = false;

      if (data.success) {
        const updated = data.order || editingCustomerOrder.value;
        editingCustomerOrder.value = null;
        try { localStorage.removeItem('bfm_editing_order'); } catch (e) {}
        cart.value = [];
        saveCart();
        showToast(`🎉 Order #${updated.order_code} updated successfully!`);
        fetchCustomerOrders();
        goToOrderConfirmed(updated);
      } else {
        showToast(data.message || 'Error updating order.');
      }
    } catch (err) {
      orderSubmitting.value = false;
      showToast('Error updating order.');
    }
    return;
  }

  // 2. Normal New Order Submission
  const payload = {
    customer_name: orderForm.value.name,
    phone: orderForm.value.phone,
    address: orderForm.value.address,
    latitude: orderForm.value.latitude || null,
    longitude: orderForm.value.longitude || null,
    slot: orderForm.value.slot,
    items: itemsPayload,
    subtotal: cartTotalPrice.value,
    delivery_fee: computedDeliveryFee.value,
    total_amount: grandTotal.value,
    payment_method: orderForm.value.paymentMethod
  };

  try {
    const headers = { 'Content-Type': 'application/json' };
    if (customerToken.value) {
      headers['Authorization'] = `Bearer ${customerToken.value}`;
    }

    const res = await fetch('/api/orders', {
      method: 'POST',
      headers,
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    orderSubmitting.value = false;

    if (data.success) {
      if (data.order) {
        lastConfirmedOrder.value = data.order;
        if (!customerOrders.value.some(o => o.id === data.order.id)) {
          customerOrders.value.unshift(data.order);
        }
        try {
          localStorage.setItem('bfm_last_confirmed_order', JSON.stringify(data.order));
          localStorage.setItem('bfm_cached_customer_orders', JSON.stringify(customerOrders.value));
        } catch (e) {}
      }
      cart.value = [];
      saveCart();
      isCheckoutModalOpen.value = false;
      showToast(`🎉 Order #${data.order.order_code} placed! Delivery for ${orderForm.value.slot}.`);
      fetchCustomerOrders();
      goToOrderConfirmed(data.order);
    } else {
      showToast(data.message || 'Error placing order.');
    }
  } catch (err) {
    orderSubmitting.value = false;
    showToast('Error placing order.');
  }
}

// Admin Actions
async function handleAdminLogin() {
  adminLoginError.value = '';
  adminLoginLoading.value = true;
  try {
    const res = await fetch('/api/admin/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(adminLoginForm.value)
    });
    const data = await res.json();
    adminLoginLoading.value = false;

    if (data.success) {
      adminUser.value = data.admin;
      adminToken.value = data.token;
      localStorage.setItem('bfm_admin_user', JSON.stringify(data.admin));
      localStorage.setItem('bfm_admin_token', data.token);
      touchSessionActivity(true);
      showToast('Admin login successful!');
      fetchAdminOrders();
      fetchAdminStats();
      fetchAdminCategories();
      fetchAdminProducts();
      fetchAdminCustomers();
    } else {
      adminLoginError.value = data.message || 'Invalid admin credentials.';
    }
  } catch (err) {
    adminLoginLoading.value = false;
    adminLoginError.value = 'Admin login failed.';
  }
}

function handleAdminLogout() {
  adminUser.value = null;
  adminToken.value = '';
  localStorage.removeItem('bfm_admin_user');
  localStorage.removeItem('bfm_admin_token');
  showToast('Logged out of Admin Portal.');
}

function openAdminChangePasswordModal() {
  dashboardPasswordForm.value = { current: '', new: '', confirm: '' };
  dashboardPasswordError.value = '';
  isAdminChangePasswordOpen.value = true;
}

async function handleAdminChangePassword() {
  adminChangePasswordError.value = '';
  adminChangePasswordSuccess.value = '';

  if (adminChangePasswordForm.value.new !== adminChangePasswordForm.value.confirm) {
    adminChangePasswordError.value = 'New password and confirm password do not match.';
    return;
  }
  if (adminChangePasswordForm.value.new.length < 4) {
    adminChangePasswordError.value = 'Password must be at least 4 characters long.';
    return;
  }

  adminChangePasswordLoading.value = true;
  try {
    const res = await fetch('/api/admin/change-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        login: adminChangePasswordForm.value.login,
        current_password: adminChangePasswordForm.value.current,
        new_password: adminChangePasswordForm.value.new
      })
    });
    const data = await res.json();
    adminChangePasswordLoading.value = false;

    if (data.success) {
      adminChangePasswordSuccess.value = 'Admin password updated successfully! Please sign in with your new password.';
      showToast('Admin password updated successfully!');
      adminLoginForm.value.login = adminChangePasswordForm.value.login;
      adminLoginForm.value.password = adminChangePasswordForm.value.new;
      setTimeout(() => {
        adminAuthView.value = 'login';
        adminChangePasswordForm.value = { login: '', current: '', new: '', confirm: '' };
        adminChangePasswordSuccess.value = '';
      }, 1500);
    } else {
      adminChangePasswordError.value = data.message || 'Incorrect current password or admin ID.';
    }
  } catch (err) {
    adminChangePasswordLoading.value = false;
    adminChangePasswordError.value = 'Could not connect to the server.';
  }
}

async function handleAdminSendForgotOtp() {
  adminForgotError.value = '';
  adminForgotSuccess.value = '';
  if (!adminForgotForm.value.phone || adminForgotForm.value.phone.length !== 10) {
    adminForgotError.value = 'Please enter a valid 10-digit mobile number.';
    return;
  }

  adminForgotLoading.value = true;
  try {
    const res = await fetch('/api/auth/send-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: adminForgotForm.value.phone })
    });
    const data = await res.json();
    adminForgotLoading.value = false;

    if (data.success) {
      adminForgotForm.value.otpSent = true;
      if (data.dev_otp) {
        adminForgotForm.value.devOtp = data.dev_otp;
        adminForgotForm.value.otp = data.dev_otp;
      }
      showToast('OTP sent to admin mobile!');
    } else {
      adminForgotError.value = data.message || 'Failed to send OTP.';
    }
  } catch (err) {
    adminForgotLoading.value = false;
    adminForgotError.value = 'Failed to send OTP.';
  }
}

async function handleAdminResetPasswordWithOtp() {
  adminForgotError.value = '';
  adminForgotSuccess.value = '';

  const cleanOtp = String(adminForgotForm.value.otp || '').replace(/\D/g, '').slice(0, 4);
  adminForgotForm.value.otp = cleanOtp;

  if (!cleanOtp || cleanOtp.length !== 4) {
    adminForgotError.value = 'Please enter a valid 4-digit numeric OTP code.';
    return;
  }
  if (!adminForgotForm.value.new_password || adminForgotForm.value.new_password.length < 4) {
    adminForgotError.value = 'Password must be at least 4 characters long.';
    return;
  }

  adminForgotLoading.value = true;
  try {
    const res = await fetch('/api/admin/reset-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        phone: adminForgotForm.value.phone,
        otp: adminForgotForm.value.otp,
        new_password: adminForgotForm.value.new_password
      })
    });
    const data = await res.json();
    adminForgotLoading.value = false;

    if (data.success) {
      adminForgotSuccess.value = 'Admin password reset successfully! Please sign in.';
      showToast('Password reset successfully!');
      adminLoginForm.value.login = adminForgotForm.value.phone;
      adminLoginForm.value.password = adminForgotForm.value.new_password;
      setTimeout(() => {
        adminAuthView.value = 'login';
        adminForgotForm.value = { phone: '', otp: '', new_password: '', otpSent: false, devOtp: '' };
        adminForgotSuccess.value = '';
      }, 1500);
    } else {
      adminForgotError.value = data.message || 'Invalid or expired OTP.';
    }
  } catch (err) {
    adminForgotLoading.value = false;
    adminForgotError.value = 'Failed to reset password.';
  }
}

async function handleDashboardAdminChangePassword() {
  dashboardPasswordError.value = '';
  if (dashboardPasswordForm.value.new !== dashboardPasswordForm.value.confirm) {
    dashboardPasswordError.value = 'New password and confirm password do not match.';
    return;
  }
  if (dashboardPasswordForm.value.new.length < 4) {
    dashboardPasswordError.value = 'Password must be at least 4 characters long.';
    return;
  }

  dashboardPasswordLoading.value = true;
  try {
    const res = await fetch('/api/admin/change-password', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        login: adminUser.value.phone || adminUser.value.email,
        current_password: dashboardPasswordForm.value.current,
        new_password: dashboardPasswordForm.value.new
      })
    });
    const data = await res.json();
    dashboardPasswordLoading.value = false;

    if (data.success) {
      showToast('Admin password updated successfully!');
      isAdminChangePasswordOpen.value = false;
      dashboardPasswordForm.value = { current: '', new: '', confirm: '' };
    } else {
      dashboardPasswordError.value = data.message || 'Incorrect current password.';
    }
  } catch (err) {
    dashboardPasswordLoading.value = false;
    dashboardPasswordError.value = 'Failed to update password.';
  }
}

// Delivery Slots Management (Admin)
function addNewDeliverySlot() {
  if (!Array.isArray(settingsForm.value.delivery_slots)) {
    settingsForm.value.delivery_slots = [];
  }
  settingsForm.value.delivery_slots.push({
    name: 'Evening Slot (4:30 PM - 7:00 PM)',
    cutoff: '18:30',
    active: true
  });
}

function removeDeliverySlot(index) {
  if (settingsForm.value.delivery_slots.length <= 1) {
    showToast('At least one delivery slot is required.');
    return;
  }
  settingsForm.value.delivery_slots.splice(index, 1);
}

// Day-Specific Slot Availability Toggles (Today, Tomorrow, and Custom Date Overrides)
const newSlotOverrideDate = ref('');
const newSlotOverrideName = ref('');

function isSlotDisabledToday(slotName) {
  return Array.isArray(settingsForm.value.disabled_slots_today) && settingsForm.value.disabled_slots_today.includes(slotName);
}

function isSlotDisabledTomorrow(slotName) {
  return Array.isArray(settingsForm.value.disabled_slots_tomorrow) && settingsForm.value.disabled_slots_tomorrow.includes(slotName);
}

function toggleSlotForToday(slotName) {
  if (!Array.isArray(settingsForm.value.disabled_slots_today)) {
    settingsForm.value.disabled_slots_today = [];
  }
  const idx = settingsForm.value.disabled_slots_today.indexOf(slotName);
  if (idx > -1) {
    settingsForm.value.disabled_slots_today.splice(idx, 1);
    showToast(`Slot "${slotName}" is now OPEN for Today.`);
  } else {
    settingsForm.value.disabled_slots_today.push(slotName);
    showToast(`Slot "${slotName}" is now CLOSED (OFF) for Today.`);
  }
}

function toggleSlotForTomorrow(slotName) {
  if (!Array.isArray(settingsForm.value.disabled_slots_tomorrow)) {
    settingsForm.value.disabled_slots_tomorrow = [];
  }
  const idx = settingsForm.value.disabled_slots_tomorrow.indexOf(slotName);
  if (idx > -1) {
    settingsForm.value.disabled_slots_tomorrow.splice(idx, 1);
    showToast(`Slot "${slotName}" is now OPEN for Tomorrow.`);
  } else {
    settingsForm.value.disabled_slots_tomorrow.push(slotName);
    showToast(`Slot "${slotName}" is now CLOSED (OFF) for Tomorrow.`);
  }
}

function addSlotDateOverride() {
  if (!newSlotOverrideDate.value || !newSlotOverrideName.value) {
    showToast('Please select both a date and a slot.');
    return;
  }
  if (!Array.isArray(settingsForm.value.slot_date_overrides)) {
    settingsForm.value.slot_date_overrides = [];
  }
  settingsForm.value.slot_date_overrides.push({
    date: newSlotOverrideDate.value,
    slot_name: newSlotOverrideName.value
  });
  showToast(`Slot "${newSlotOverrideName.value}" disabled for ${newSlotOverrideDate.value}.`);
  newSlotOverrideDate.value = '';
}

function removeSlotDateOverride(index) {
  if (Array.isArray(settingsForm.value.slot_date_overrides)) {
    settingsForm.value.slot_date_overrides.splice(index, 1);
    showToast('Date override removed.');
  }
}

// Category Management (Admin)
function openAddCategoryModal() {
  editingCategoryId.value = null;
  categoryForm.value = {
    name: '',
    slug: '',
    icon: '🥬',
    image: '',
    is_active: true
  };
  isCategoryModalOpen.value = true;
}

function openEditCategoryModal(cat) {
  editingCategoryId.value = cat.id;
  categoryForm.value = {
    name: cat.name,
    slug: cat.slug,
    icon: cat.icon || '🥬',
    image: cat.image || '',
    is_active: Boolean(cat.is_active)
  };
  isCategoryModalOpen.value = true;
}

async function saveCategory() {
  const url = editingCategoryId.value 
    ? `/api/admin/categories/${editingCategoryId.value}` 
    : '/api/admin/categories';
  const method = editingCategoryId.value ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify(categoryForm.value)
    });
    const data = await res.json();

    if (data.success) {
      showToast(data.message || 'Category saved successfully!');
      isCategoryModalOpen.value = false;
      await fetchAdminCategories();
      await fetchCategories();
      await fetchProducts();
    } else {
      showToast(data.message || 'Failed to save category');
    }
  } catch (err) {
    showToast('Failed to connect to server');
  }
}

async function toggleCategoryActive(cat) {
  try {
    const res = await fetch(`/api/admin/categories/${cat.id}/toggle`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      }
    });
    const data = await res.json();
    if (data.success) {
      cat.is_active = data.is_active;
      showToast(`Category "${cat.name}" is now ${data.is_active ? 'Active (ON)' : 'Inactive (OFF - Hidden from store)'}`);
      await fetchCategories();
      await fetchProducts();
    }
  } catch (err) {
    showToast('Failed to toggle category');
  }
}

async function deleteCategory(id) {
  showConfirmPopup({
    title: 'Delete Category?',
    message: 'Are you sure you want to delete this category? Products linked to this category may lose their category reference.',
    type: 'warning',
    confirmText: 'Yes, Delete Category',
    cancelText: 'Cancel',
    confirmColor: 'danger',
    onConfirm: async () => {
      try {
        const res = await fetch(`/api/admin/categories/${id}`, {
          method: 'DELETE',
          headers: { 'Authorization': `Bearer ${adminToken.value}` }
        });
        const data = await res.json();
        if (data.success) {
          showToast('Category deleted successfully.');
          await fetchAdminCategories();
          await fetchCategories();
          await fetchProducts();
        } else {
          showAlertPopup({
            title: 'Delete Failed',
            message: data.message || 'Failed to delete category.',
            type: 'error'
          });
        }
      } catch (err) {
        showAlertPopup({
          title: 'Error',
          message: 'Failed to delete category. Please check your connection.',
          type: 'error'
        });
      }
    }
  });
}

// Product Management (Admin)
function openAddProductModal() {
  editingProductId.value = null;
  const firstCat = adminCategoriesList.value[0]?.slug || 'vegetables';
  productForm.value = {
    name: '',
    category_id: firstCat,
    unit: '1 kg',
    price: 35,
    original_price: 45,
    image: '',
    in_stock: true,
    is_fresh_today: true,
    unit_options: [
      { unit: '500 g', price: 20 },
      { unit: '1 kg', price: 35 }
    ]
  };
  isProductModalOpen.value = true;
}

function openEditProductModal(item) {
  editingProductId.value = item.id;
  const unitOpts = Array.isArray(item.unit_options) && item.unit_options.length > 0
    ? JSON.parse(JSON.stringify(item.unit_options))
    : [{ unit: item.unit || '1 kg', price: item.price }];

  productForm.value = {
    name: item.name,
    category_id: item.category_id,
    unit: item.unit,
    price: item.price,
    original_price: item.original_price,
    image: item.image,
    in_stock: Boolean(item.in_stock),
    is_fresh_today: Boolean(item.is_fresh_today),
    unit_options: unitOpts
  };
  isProductModalOpen.value = true;
}

function addWeightOption() {
  productForm.value.unit_options.push({ unit: '', price: 0 });
}

function removeWeightOption(index) {
  if (productForm.value.unit_options.length <= 1) {
    showToast('At least one weight option is required');
    return;
  }
  productForm.value.unit_options.splice(index, 1);
}

async function saveProduct() {
  const url = editingProductId.value 
    ? `/api/admin/products/${editingProductId.value}` 
    : '/api/admin/products';
  const method = editingProductId.value ? 'PUT' : 'POST';

  const cat = adminCategoriesList.value.find(c => c.slug === productForm.value.category_id);
  const payload = {
    ...productForm.value,
    category_name: cat ? cat.name : productForm.value.category_id,
    price: productForm.value.unit_options[0]?.price || productForm.value.price,
    unit: productForm.value.unit_options[0]?.unit || productForm.value.unit
  };

  try {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.success) {
      showToast(data.message || 'Product saved successfully!');
      isProductModalOpen.value = false;
      await fetchAdminProducts();
      await fetchProducts();
    } else {
      showToast(data.message || 'Failed to save product');
    }
  } catch (err) {
    showToast('Failed to connect to server');
  }
}

async function toggleProductStock(item) {
  item.in_stock = !item.in_stock;
  try {
    await fetch(`/api/admin/products/${item.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify({ in_stock: item.in_stock })
    });
    showToast(`${item.name}: ${item.in_stock ? 'In Stock' : 'Out of Stock'}`);
    fetchProducts();
  } catch (err) {}
}

async function deleteProduct(id) {
  showConfirmPopup({
    title: 'Delete Product?',
    message: 'Are you sure you want to delete this product from the store catalog?',
    type: 'warning',
    confirmText: 'Yes, Delete Product',
    cancelText: 'Cancel',
    confirmColor: 'danger',
    onConfirm: async () => {
      try {
        await fetch(`/api/admin/products/${id}`, {
          method: 'DELETE',
          headers: { 'Authorization': `Bearer ${adminToken.value}` }
        });
        adminProductsList.value = adminProductsList.value.filter(p => p.id !== id);
        products.value = products.value.filter(p => p.id !== id);
        showToast('Product deleted successfully.');
      } catch (err) {
        showAlertPopup({
          title: 'Error',
          message: 'Failed to delete product. Please check your connection.',
          type: 'error'
        });
      }
    }
  });
}

// Admin Authentication Verification Helper
function checkAdminAuth(res) {
  if (res.status === 401 || res.status === 403) {
    adminUser.value = null;
    adminToken.value = '';
    localStorage.removeItem('bfm_admin_user');
    localStorage.removeItem('bfm_admin_token');
    return false;
  }
  return true;
}

// Data Fetching
async function fetchAdminOrders() {
  if (!adminToken.value) return;
  try {
    const params = new URLSearchParams();
    if (adminFilterStartDate.value) params.append('start_date', adminFilterStartDate.value);
    if (adminFilterEndDate.value) params.append('end_date', adminFilterEndDate.value);
    if (adminFilterStatus.value && adminFilterStatus.value !== 'all') params.append('status', adminFilterStatus.value);
    if (adminSelectedSlotFilter.value && adminSelectedSlotFilter.value !== 'all') params.append('slot', adminSelectedSlotFilter.value);
    if (adminOrderSearch.value) params.append('search', adminOrderSearch.value);

    const qs = params.toString() ? `?${params.toString()}` : '';
    const res = await fetch(`/api/admin/orders${qs}`, {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      }
    });
    if (!checkAdminAuth(res)) return;
    const data = await res.json();
    if (data.orders) {
      adminOrdersList.value = data.orders;
    }
    if (data.summary) {
      adminOrdersSummary.value = data.summary;
    }
  } catch (err) {}
}

async function fetchAdminStats() {
  if (!adminToken.value) return;
  try {
    const res = await fetch('/api/admin/stats', {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      }
    });
    if (!checkAdminAuth(res)) return;
    const data = await res.json();
    if (data) {
      adminStats.value = {
        totalOrders: data.total_orders,
        totalRevenue: data.total_revenue,
        totalCustomers: data.total_customers || 0,
        pending_orders: data.pending_orders || 0,
        cancelled_orders: data.cancelled_orders || 0,
        edited_orders: data.edited_orders || 0,
        delivered_orders: data.delivered_orders || 0,
      };
    }
  } catch (err) {}
}

async function fetchAdminCategories() {
  if (!adminToken.value) return;
  try {
    const res = await fetch('/api/admin/categories', {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      }
    });
    if (!checkAdminAuth(res)) return;
    const data = await res.json();
    if (data.categories) {
      adminCategoriesList.value = data.categories;
    }
  } catch (err) {}
}

async function fetchAdminProducts() {
  try {
    const res = await fetch('/api/products?all=1', {
      headers: {
        'Accept': 'application/json',
        ...(adminToken.value ? { 'Authorization': `Bearer ${adminToken.value}` } : {})
      }
    });
    const data = await res.json();
    if (data.products) {
      adminProductsList.value = data.products;
    }
  } catch (err) {}
}

async function fetchCategories() {
  try {
    const res = await fetch('/api/categories');
    const data = await res.json();
    if (data.categories) {
      categories.value = data.categories;
      try {
        localStorage.setItem('bfm_cached_categories', JSON.stringify(data.categories));
      } catch (e) {}
      if (adminCategoriesList.value.length === 0) {
        adminCategoriesList.value = data.categories;
      }
    }
  } catch (err) {}
}

const isProductSearching = ref(false);
let productSearchTimer = null;

async function fetchProducts(search = '') {
  isProductSearching.value = true;
  try {
    const params = new URLSearchParams();
    if (search && search.trim()) {
      params.append('search', search.trim());
    }
    const qs = params.toString() ? `?${params.toString()}` : '';
    const res = await fetch(`/api/products${qs}`);
    const data = await res.json();
    if (data.products) {
      products.value = data.products;
      if (!search || !search.trim()) {
        try {
          localStorage.setItem('bfm_cached_products', JSON.stringify(data.products));
        } catch (e) {}
      }
    }
  } catch (err) {
  } finally {
    isProductSearching.value = false;
  }
}

function debounceSearchProducts() {
  clearTimeout(productSearchTimer);
  productSearchTimer = setTimeout(() => {
    fetchProducts(searchQuery.value);
  }, 350);
}

function clearProductSearch() {
  searchQuery.value = '';
  clearTimeout(productSearchTimer);
  fetchProducts('');
}

function resetFilters() {
  selectedCategory.value = 'all';
  quickFilter.value = 'all';
  clearProductSearch();
  goToShop();
}

async function fetchCustomerOrders() {
  if (!customerToken.value) return;
  try {
    const res = await fetch('/api/orders/my-orders', {
      headers: { 'Authorization': `Bearer ${customerToken.value}` }
    });
    const data = await res.json();
    if (data.orders) {
      customerOrders.value = data.orders;
      try {
        localStorage.setItem('bfm_cached_customer_orders', JSON.stringify(data.orders));
      } catch (e) {}
    }
  } catch (err) {}
}

async function fetchSettings() {
  try {
    const res = await fetch('/api/settings');
    const data = await res.json();
    if (data) {
      storeSettings.value = { ...storeSettings.value, ...data };
      settingsForm.value = JSON.parse(JSON.stringify(storeSettings.value));
      try {
        localStorage.setItem('bfm_store_settings', JSON.stringify(storeSettings.value));
      } catch (e) {}
    }
  } catch (err) {}
}

async function saveStoreSettings() {
  settingsSaving.value = true;
  try {
    const res = await fetch('/api/admin/settings', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify(settingsForm.value)
    });
    const data = await res.json();
    settingsSaving.value = false;
    if (data.success) {
      storeSettings.value = { ...storeSettings.value, ...data.settings };
      try {
        localStorage.setItem('bfm_store_settings', JSON.stringify(storeSettings.value));
      } catch (e) {}
      showToast('Delivery slots & per-km settings saved successfully! ✓');
    } else {
      showToast(data.message || 'Failed to save settings.');
    }
  } catch (err) {
    settingsSaving.value = false;
    showToast('Failed to save settings.');
  }
}

async function updateOrderStatus(orderId, status) {
  try {
    const res = await fetch(`/api/admin/orders/${orderId}/status`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${adminToken.value}`
      },
      body: JSON.stringify({ status })
    });
    const data = await res.json();
    if (data.success) {
      showToast(`Order status updated: ${status}`);
      fetchAdminOrders();
      fetchAdminStats();
    }
  } catch (err) {
    showToast('Failed to update status');
  }
}

function getOrderStatusClass(status) {
  switch (status) {
    case 'Pending': return 'bg-amber-100 text-amber-900 border-amber-300';
    case 'Packed': return 'bg-blue-100 text-blue-900 border-blue-300';
    case 'Out for Delivery': return 'bg-purple-100 text-purple-900 border-purple-300';
    case 'Delivered': return 'bg-emerald-100 text-emerald-900 border-emerald-300';
    case 'Cancelled': return 'bg-rose-100 text-rose-900 border-rose-300';
    default: return 'bg-slate-100 text-slate-800 border-slate-300';
  }
}

function formatDate(iso) {
  if (!iso) return 'Recent';
  const d = new Date(iso);
  if (isNaN(d.getTime())) return String(iso);
  return d.toLocaleDateString('gu-IN', {
    timeZone: 'Asia/Kolkata',
    day: 'numeric',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  });
}

// Proper Popup Dialog System (Replaces all browser alerts & confirms)
function showConfirmPopup({ title, message, confirmText = 'Yes, Confirm', cancelText = 'Cancel', confirmColor = 'danger', onConfirm, onCancel, type = 'warning' }) {
  appPopup.value = {
    isOpen: true,
    isConfirm: true,
    type,
    title,
    message,
    confirmText,
    cancelText,
    confirmColor,
    onConfirm,
    onCancel
  };
}

function showAlertPopup({ title, message, type = 'info', confirmText = 'OK, Got it (સમજાઈ ગયું)', onConfirm }) {
  appPopup.value = {
    isOpen: true,
    isConfirm: false,
    type,
    title,
    message,
    confirmText,
    cancelText: '',
    confirmColor: type === 'error' ? 'danger' : (type === 'warning' ? 'amber' : 'emerald'),
    onConfirm,
    onCancel: null
  };
}

function handlePopupConfirm() {
  const cb = appPopup.value.onConfirm;
  appPopup.value.isOpen = false;
  if (typeof cb === 'function') {
    cb();
  }
}

function handlePopupCancel() {
  const cb = appPopup.value.onCancel;
  appPopup.value.isOpen = false;
  if (typeof cb === 'function') {
    cb();
  }
}

function handlePopupBackdrop() {
  // Clicking outside NEVER executes destructive actions! Always safely closes/cancels.
  handlePopupCancel();
}

function hideToast() {
  toast.value.show = false;
  if (toast.value.timer) {
    clearTimeout(toast.value.timer);
    toast.value.timer = null;
  }
}

function showToast(msg, explicitType = null, explicitTitle = null) {
  if (!msg) return;
  toastMessage.value = msg;
  if (toast.value.timer) {
    clearTimeout(toast.value.timer);
    toast.value.timer = null;
  }

  // Determine type automatically if not explicitly given
  let type = explicitType;
  const lower = String(msg).toLowerCase();
  if (!type) {
    if (msg.includes('❌') || lower.includes('error') || lower.includes('failed') || lower.includes('invalid') || lower.includes('expired') || lower.includes('wrong') || lower.includes('નિષ્ફળ') || lower.includes('ક્ષતિ')) {
      type = 'error';
    } else if (msg.includes('🎉') || msg.includes('✅') || msg.includes('✓') || lower.includes('success') || lower.includes('placed') || lower.includes('added') || lower.includes('saved') || lower.includes('updated') || lower.includes('cleared') || lower.includes('સફળ') || lower.includes('કન્ફર્મ')) {
      type = 'success';
    } else if (msg.includes('⚠️') || lower.includes('warning') || lower.includes('closed') || lower.includes('holiday') || lower.includes('cutoff') || lower.includes('notice') || lower.includes('રજા') || lower.includes('બંધ')) {
      type = 'warning';
    } else {
      type = 'info';
    }
  }


  let title = explicitTitle;
  if (!title) {
    if (type === 'success') title = 'Success (સફળ)';
    else if (type === 'error') title = 'Error (ક્ષતિ)';
    else if (type === 'warning') title = 'Notice (ધ્યાન આપો)';
    else title = 'Notification';
  }

  toast.value = {
    show: true,
    message: String(msg).trim(),
    title,
    type,
    timer: null
  };

  toast.value.timer = setTimeout(() => {
    toast.value.show = false;
  }, 4200);
}
</script>
