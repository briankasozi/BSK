<?php include 'includes/header.php'; ?>

<main>
    <?php include 'includes/page-header.php'; ?>

    
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Admission Process</h2>
            <div class="max-w-4xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8 mb-12">
                    <div class="text-center">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-blue-600">1</span>
                        </div>
                        <h3 class="font-semibold mb-2">Application</h3>
                        <p class="text-sm text-gray-600">Submit online application form with required documents</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-600">2</span>
                        </div>
                        <h3 class="font-semibold mb-2">Assessment</h3>
                        <p class="text-sm text-gray-600">Take placement test and attend interview session</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-yellow-600">3</span>
                        </div>
                        <h3 class="font-semibold mb-2">Review</h3>
                        <p class="text-sm text-gray-600">Application review by admissions committee</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-purple-600">4</span>
                        </div>
                        <h3 class="font-semibold mb-2">Enrollment</h3>
                        <p class="text-sm text-gray-600">Complete enrollment and payment procedures</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Online Application Form</h2>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <form id="admissionForm" class="space-y-6">
                        
                        <div>
                            <h3 class="text-xl font-semibold mb-4 text-gray-800">Student Information</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                    <input type="text" name="firstName" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                    <input type="text" name="lastName" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                                    <input type="date" name="dateOfBirth" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                                    <select name="gender" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Applying for Grade/Level *</label>
                                    <select name="grade" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Grade</option>
                                        <option value="grade-1">Grade 1 (Primary)</option>
                                        <option value="grade-2">Grade 2 (Primary)</option>
                                        <option value="grade-3">Grade 3 (Primary)</option>
                                        <option value="grade-4">Grade 4 (Primary)</option>
                                        <option value="grade-5">Grade 5 (Primary)</option>
                                        <option value="grade-6">Grade 6 (Primary)</option>
                                        <option value="s1">S1 (Secondary)</option>
                                        <option value="s2">S2 (Secondary)</option>
                                        <option value="s3">S3 (Secondary)</option>
                                        <option value="s4">S4 (Secondary)</option>
                                        <option value="s5">S5 (A-Level)</option>
                                        <option value="s6">S6 (A-Level)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <h3 class="text-xl font-semibold mb-4 text-gray-800">Parent/Guardian Information</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Parent/Guardian Name *</label>
                                    <input type="text" name="parentName" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Relationship *</label>
                                    <select name="relationship" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Relationship</option>
                                        <option value="father">Father</option>
                                        <option value="mother">Mother</option>
                                        <option value="guardian">Guardian</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                    <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Home Address *</label>
                                    <textarea name="address" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <h3 class="text-xl font-semibold mb-4 text-gray-800">Previous School Information</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Previous School Name</label>
                                    <input type="text" name="previousSchool" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Grade Completed</label>
                                    <input type="text" name="lastGrade" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Transfer</label>
                                    <textarea name="transferReason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <h3 class="text-xl font-semibold mb-4 text-gray-800">Additional Information</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Special Needs or Medical Conditions</label>
                                    <textarea name="specialNeeds" rows="3" placeholder="Please describe any special needs, medical conditions, or learning difficulties we should be aware of" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Extracurricular Interests</label>
                                    <textarea name="interests" rows="3" placeholder="Sports, music, arts, clubs, etc." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">How did you hear about BSK School?</label>
                                    <select name="hearAbout" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select option</option>
                                        <option value="website">School Website</option>
                                        <option value="referral">Friend/Family Referral</option>
                                        <option value="social-media">Social Media</option>
                                        <option value="advertisement">Advertisement</option>
                                        <option value="event">School Event</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <div class="flex items-center mb-4">
                                <input type="checkbox" name="terms" required class="mr-2">
                                <label class="text-sm text-gray-700">
                                    I agree to the terms and conditions and confirm that all information provided is accurate *
                                </label>
                            </div>
                            <button type="submit" class="w-full bg-purple-600 text-white py-3 px-6 rounded-md hover:bg-purple-700 transition duration-300 font-semibold">
                                Submit Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Required Documents</h2>
                <div class="bg-blue-50 rounded-lg p-8">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-lg mb-4 text-blue-800">For New Students:</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Birth certificate (certified copy)</li>
                                <li>• Previous school transcripts</li>
                                <li>• Transfer letter (if applicable)</li>
                                <li>• Medical records/immunization</li>
                                <li>• Recent passport photos (4)</li>
                                <li>• Copy of parent/guardian ID</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg mb-4 text-blue-800">For International Students:</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Passport copy</li>
                                <li>• Student visa (if required)</li>
                                <li>• Academic records (translated)</li>
                                <li>• English proficiency certificate</li>
                                <li>• Health insurance proof</li>
                                <li>• Embassy clearance letter</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-8 text-gray-800">Fee Structure</h2>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="border-r md:border-r-gray-200 pr-6">
                            <h4 class="font-semibold text-xl mb-4 text-gray-800">Primary School</h4>
                            <p class="text-2xl font-bold text-blue-600 mb-2">$1,200</p>
                            <p class="text-sm text-gray-600">per term</p>
                        </div>
                        <div class="border-r md:border-r-gray-200 pr-6">
                            <h4 class="font-semibold text-xl mb-4 text-gray-800">Secondary School</h4>
                            <p class="text-2xl font-bold text-green-600 mb-2">$1,500</p>
                            <p class="text-sm text-gray-600">per term</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-xl mb-4 text-gray-800">A-Levels</h4>
                            <p class="text-2xl font-bold text-purple-600 mb-2">$1,800</p>
                            <p class="text-sm text-gray-600">per term</p>
                        </div>
                    </div>
                    <div class="mt-8 p-4 bg-yellow-50 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <strong>Note:</strong> Fees include tuition, textbooks, and basic materials. 
                            Additional costs may apply for meals, transportation, and extracurricular activities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-8 text-gray-800">Need Help with Your Application?</h2>
            <p class="text-lg text-gray-600 mb-8">Our admissions team is here to assist you every step of the way.</p>
            <div class="space-x-4">
                <a href="contact" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition duration-300">Contact Admissions</a>
                <a href="tel:+256700000000" class="border-2 border-purple-600 text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-purple-600 hover:text-white transition duration-300">Call Now</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script>
document.getElementById('admissionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Basic form validation
    const requiredFields = ['firstName', 'lastName', 'dateOfBirth', 'gender', 'grade', 'parentName', 'relationship', 'phone', 'email', 'address'];
    let isValid = true;
    
    requiredFields.forEach(field => {
        const input = this.elements[field];
        if (!input.value.trim()) {
            input.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            input.style.borderColor = '#d1d5db';
        }
    });
    
    const termsCheckbox = this.elements['terms'];
    if (!termsCheckbox.checked) {
        alert('Please accept the terms and conditions to proceed.');
        isValid = false;
    }
    
    if (isValid) {
        alert('Thank you for your application! We will contact you within 2-3 business days to schedule your assessment.');
        // Here you would normally submit the form data to a server
        this.reset();
    } else {
        alert('Please fill in all required fields.');
    }
});
</script>
