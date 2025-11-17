{{-- resources/views/components/feedback-modal.blade.php --}}
<!-- Only show when isOpen is true -->
<template x-if="isOpen">
  <div @keydown.escape="closeModal()" 
       @click="closeModal()"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 flex items-center justify-center p-4 z-50 modal-backdrop-overlay">
  
    <div @click.stop
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    
    <!-- Modal Content -->
    
    <!-- Modal Header -->
    <div class="flex justify-between items-center p-6 border-b border-gray-200">
      <h3 class="text-2xl font-bold text-gray-900">Send Feedback</h3>
      <button @click="closeModal()" 
              class="text-gray-400 hover:text-gray-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="p-6">
      <!-- Alternative Feedback Link -->
      <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
          </svg>
          <span class="text-sm text-blue-800">
            <strong>Announcement:</strong> Please submit a feedback too to our 
            <a href="https://forms.gle/e13Tyso9UioP6gv1A" 
               target="_blank" 
               class="text-blue-600 hover:text-blue-800 underline font-medium">
              Google Form
            </a>
          </span>
        </div>
      </div>

      <!-- Success Message -->
      <div x-show="showSuccess" x-transition:enter="transition ease-out duration-300"
           class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span class="font-medium">Thank you for your feedback! We'll review it shortly.</span>
        </div>
      </div>

      <!-- Error Message -->
      <div x-show="showError" x-transition:enter="transition ease-out duration-300"
           class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
          <span class="font-medium" x-text="errorMessage">Something went wrong. Please try again.</span>
        </div>
      </div>

      <!-- Feedback Form -->
      <form @submit.prevent="submitFeedback()" @click.stop x-show="!showSuccess">
        <div class="space-y-6">
          <!-- Personal Information -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Full Name <span class="text-red-500" x-show="!form.anonymous">*</span>
              </label>
              <input type="text" 
                     id="name" 
                     x-model="form.name"
                     :disabled="form.anonymous"
                     :required="!form.anonymous"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                     :class="form.anonymous ? 'bg-gray-100 text-gray-400' : ''"
                     placeholder="Enter your full name"
                     maxlength="255">
              
              <!-- Anonymous Checkbox -->
              <div class="flex items-center mt-3">
                <input type="checkbox" 
                       id="anonymous" 
                       x-model="form.anonymous"
                       @change="if(form.anonymous) form.name = 'Anonymous'"
                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                <label for="anonymous" class="ml-2 text-sm text-gray-700">
                  Submit feedback anonymously
                </label>
              </div>
              
              <p x-show="errors.name" x-text="errors.name" class="text-red-500 text-sm mt-1"></p>
            </div>
            
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email Address <span class="text-red-500">*</span>
              </label>
              <input type="email" 
                     id="email" 
                     x-model="form.email"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                     placeholder="Enter your email address"
                     required
                     maxlength="255">
              <p x-show="errors.email" x-text="errors.email" class="text-red-500 text-sm mt-1"></p>
            </div>
          </div>

          <!-- Category and Rating -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                Category <span class="text-red-500">*</span>
              </label>
              <select id="category" 
                      x-model="form.category"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                      required>
                <option value="">Select a category</option>
                <option value="general_feedback">General Feedback</option>
                <option value="bug_report">Bug Report</option>
                <option value="feature_request">Feature Request</option>
                <option value="suggestion">Suggestion</option>
                <option value="complaint">Complaint</option>
              </select>
              <p x-show="errors.category" x-text="errors.category" class="text-red-500 text-sm mt-1"></p>
            </div>

            <div>
              <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                Overall Rating (Optional)
              </label>
              <div class="flex items-center space-x-2">
                <template x-for="star in 5" :key="star">
                  <button type="button" 
                          @click.stop="form.rating = star"
                          class="text-2xl transition-colors focus:outline-none hover:scale-110"
                          :class="star <= form.rating ? 'text-yellow-400' : 'text-gray-300'">
                    ★
                  </button>
                </template>
                <span x-show="form.rating" x-text="form.rating + '/5'" class="text-sm text-gray-600 ml-2"></span>
              </div>
            </div>
          </div>

          <!-- Subject -->
          <div>
            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
              Subject <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   id="subject" 
                   x-model="form.subject"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors"
                   placeholder="Brief description of your feedback"
                   required
                   maxlength="500">
            <p x-show="errors.subject" x-text="errors.subject" class="text-red-500 text-sm mt-1"></p>
          </div>

          <!-- Message -->
          <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
              Message <span class="text-red-500">*</span>
            </label>
            <textarea id="message" 
                      x-model="form.message"
                      rows="5"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors resize-vertical"
                      placeholder="Please provide detailed feedback, suggestions, or report any issues you've encountered..."
                      required
                      maxlength="5000"></textarea>
            <div class="flex justify-between items-center mt-1">
              <p x-show="errors.message" x-text="errors.message" class="text-red-500 text-sm"></p>
              <span class="text-sm text-gray-500" x-text="form.message.length + '/5000'"></span>
            </div>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">
          <button type="button" 
                  @click.stop="closeModal()" 
                  class="w-full sm:w-auto px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
            Cancel
          </button>
          <button type="submit" 
                  :disabled="isSubmitting"
                  class="w-full sm:w-auto px-6 py-3 bg-red-800 text-white rounded-lg hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
            <span x-show="!isSubmitting">Send Feedback</span>
            <span x-show="isSubmitting" class="flex items-center justify-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Submitting...
            </span>
          </button>
        </div>
      </form>
    </div>
    </div>
  </div>
</template>

<script>
function feedbackModal() {
  return {
    isOpen: false, // Explicitly start closed
    isSubmitting: false,
    showSuccess: false,
    showError: false,
    errorMessage: '',
    form: {
      name: '',
      email: '',
      category: '',
      rating: 0,
      subject: '',
      message: '',
      anonymous: false
    },
    errors: {},
    
    // Add init function to ensure modal starts closed
    init() {
      this.isOpen = false;
    },

    openModal() {
      this.isOpen = true;
      this.resetForm();
      document.body.classList.add('overflow-hidden');
    },

    closeModal() {
      this.isOpen = false;
      document.body.classList.remove('overflow-hidden');
      setTimeout(() => {
        this.resetForm();
      }, 300);
    },

    resetForm() {
      this.form = {
        name: '',
        email: '',
        category: '',
        rating: 0,
        subject: '',
        message: '',
        anonymous: false
      };
      this.errors = {};
      this.showSuccess = false;
      this.showError = false;
      this.isSubmitting = false;
    },

    validateForm() {
      this.errors = {};
      
      if (!this.form.anonymous && !this.form.name.trim()) {
        this.errors.name = 'Name is required';
      }
      
      if (!this.form.email.trim()) {
        this.errors.email = 'Email is required';
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
        this.errors.email = 'Please enter a valid email address';
      }
      
      if (!this.form.category) {
        this.errors.category = 'Please select a category';
      }
      
      if (!this.form.subject.trim()) {
        this.errors.subject = 'Subject is required';
      }
      
      if (!this.form.message.trim()) {
        this.errors.message = 'Message is required';
      } else if (this.form.message.length < 10) {
        this.errors.message = 'Message must be at least 10 characters long';
      }
      
      return Object.keys(this.errors).length === 0;
    },

    async submitFeedback() {
      if (!this.validateForm()) {
        return;
      }

      this.isSubmitting = true;
      this.showError = false;

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
          throw new Error('CSRF token not found');
        }
        
        const response = await fetch('/feedback/submit', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
          },
          body: JSON.stringify(this.form)
        });

        const data = await response.json();

        if (response.ok) {
          this.showSuccess = true;
          setTimeout(() => {
            this.closeModal();
          }, 3000);
        } else {
          this.showError = true;
          this.errorMessage = data.message || 'Something went wrong. Please try again.';
          if (data.errors) {
            this.errors = data.errors;
          }
        }
      } catch (error) {
        console.error('Feedback submission error:', error);
        this.showError = true;
        this.errorMessage = 'Network error. Please check your connection and try again. (' + error.message + ')';
      } finally {
        this.isSubmitting = false;
      }
    }
  };
}

// Make the function globally available
window.feedbackModal = feedbackModal;
</script>