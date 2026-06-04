<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@kicukiro-lms.rw',
            'phone' => '+250 788 000 000',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Create Sample Students
        $students = collect([
            ['name' => 'Alice Mugabo', 'email' => 'alice@example.com', 'phone' => '+250 788 111 111'],
            ['name' => 'Bob Habimana', 'email' => 'bob@example.com', 'phone' => '+250 788 222 222'],
            ['name' => 'Claire Uwimana', 'email' => 'claire@example.com', 'phone' => '+250 788 333 333'],
        ]);

        $students->each(function ($student) {
            User::factory()->create(array_merge($student, [
                'password' => bcrypt('password'),
                'role' => 'student',
            ]));
        });

        // Create Sample Courses with Lessons
        $this->seedWebDevelopmentCourse();
        $this->seedDataScienceCourse();
        $this->seedBusinessManagementCourse();
        $this->seedEnglishCommunicationCourse();
        $this->seedDigitalMarketingCourse();

        // Create sample learning materials (e-books)
        $this->seedMaterials();

        // Enroll some students in courses with progress
        $students = User::where('role', 'student')->get();
        $allCourses = Course::all();

        // Alice enrolled in all courses with some lessons completed
        foreach ($allCourses as $course) {
            $lessons = $course->lessons()->orderBy('order')->get();
            $completedCount = min(rand(1, $lessons->count() - 1), max(1, $lessons->count() - 1));

            \App\Models\Enrollment::create([
                'user_id' => $students[0]->id,
                'course_id' => $course->id,
                'current_lesson_id' => $lessons[$completedCount]->id ?? $lessons->last()->id,
                'lessons_completed' => $completedCount,
                'status' => $completedCount >= $lessons->count() ? 'completed' : 'active',
            ]);

            // Mark some lessons as completed by Alice
            for ($i = 0; $i < $completedCount; $i++) {
                \Illuminate\Support\Facades\DB::table('lesson_user')->insert([
                    'lesson_id' => $lessons[$i]->id,
                    'user_id' => $students[0]->id,
                    'completed_at' => now()->subDays(rand(1, 30)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Bob enrolled in 3 courses
        for ($i = 0; $i < 3; $i++) {
            $course = $allCourses[$i];
            $lessons = $course->lessons()->orderBy('order')->get();
            $completedCount = min(rand(1, $lessons->count() - 1), max(1, $lessons->count() - 1));

            \App\Models\Enrollment::create([
                'user_id' => $students[1]->id,
                'course_id' => $course->id,
                'current_lesson_id' => $lessons[$completedCount]->id,
                'lessons_completed' => $completedCount,
                'status' => 'active',
            ]);

            for ($j = 0; $j < $completedCount; $j++) {
                \Illuminate\Support\Facades\DB::table('lesson_user')->insert([
                    'lesson_id' => $lessons[$j]->id,
                    'user_id' => $students[1]->id,
                    'completed_at' => now()->subDays(rand(1, 20)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Claire enrolled in 2 courses, first one completed
        $firstCourse = $allCourses[0];
        $firstLessons = $firstCourse->lessons()->orderBy('order')->get();

        \App\Models\Enrollment::create([
            'user_id' => $students[2]->id,
            'course_id' => $firstCourse->id,
            'lessons_completed' => $firstLessons->count(),
            'status' => 'completed',
        ]);

        foreach ($firstLessons as $lesson) {
            \Illuminate\Support\Facades\DB::table('lesson_user')->insert([
                'lesson_id' => $lesson->id,
                'user_id' => $students[2]->id,
                'completed_at' => now()->subDays(rand(1, 15)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $thirdCourse = $allCourses[2];
        $thirdLessons = $thirdCourse->lessons()->orderBy('order')->get();

        \App\Models\Enrollment::create([
            'user_id' => $students[2]->id,
            'course_id' => $thirdCourse->id,
            'current_lesson_id' => $thirdLessons[3]->id ?? $thirdLessons->last()->id,
            'lessons_completed' => 3,
            'status' => 'active',
        ]);

        for ($j = 0; $j < 3; $j++) {
            \Illuminate\Support\Facades\DB::table('lesson_user')->insert([
                'lesson_id' => $thirdLessons[$j]->id,
                'user_id' => $students[2]->id,
                'completed_at' => now()->subDays(rand(1, 10)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── Seed Sample Leave Requests ──
        $this->seedLeaveRequests($students);
    }

    private function seedLeaveRequests($students): void
    {
        $admin = User::where('role', 'admin')->first();

        $leaveData = [
            [
                'user_id' => $students[0]->id,
                'leave_type' => 'annual',
                'start_date' => now()->addDays(14),
                'end_date' => now()->addDays(18),
                'reason' => 'Family vacation to visit relatives in the Northern Province.',
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ],
            [
                'user_id' => $students[0]->id,
                'leave_type' => 'sick',
                'start_date' => now()->subDays(5),
                'end_date' => now()->subDays(3),
                'reason' => 'Medical appointment and recovery from illness.',
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ],
            [
                'user_id' => $students[1]->id,
                'leave_type' => 'personal',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(8),
                'reason' => 'Personal family matter that requires my attention.',
                'status' => 'pending',
            ],
            [
                'user_id' => $students[1]->id,
                'leave_type' => 'annual',
                'start_date' => now()->addMonths(2),
                'end_date' => now()->addMonths(2)->addDays(4),
                'reason' => 'Annual leave for end-of-year break.',
                'status' => 'pending',
            ],
            [
                'user_id' => $students[2]->id,
                'leave_type' => 'maternity',
                'start_date' => now()->addMonths(1),
                'end_date' => now()->addMonths(4),
                'reason' => 'Maternity leave as per company policy.',
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ],
            [
                'user_id' => $students[2]->id,
                'leave_type' => 'sick',
                'start_date' => now()->subDays(10),
                'end_date' => now()->subDays(9),
                'reason' => 'Flu symptoms - doctor recommended rest.',
                'status' => 'rejected',
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'admin_notes' => 'Please provide a doctor\'s note for sick leave approval.',
            ],
            [
                'user_id' => $students[0]->id,
                'leave_type' => 'public_holiday',
                'start_date' => now()->addWeeks(3),
                'end_date' => now()->addWeeks(3),
                'reason' => 'Public holiday observance - Liberation Day.',
                'status' => 'pending',
            ],
            [
                'user_id' => $students[1]->id,
                'leave_type' => 'annual',
                'start_date' => now()->subMonths(3),
                'end_date' => now()->subMonths(3)->addDays(9),
                'reason' => 'Annual leave taken earlier this year.',
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now()->subMonths(3),
            ],
        ];

        foreach ($leaveData as $data) {
            \App\Models\LeaveRequest::create($data);
        }

        $this->command->info('Seeded ' . count($leaveData) . ' leave requests.');
    }


    private function seedMaterials(): void
    {
        $courses = Course::all();
        $webDev = $courses->firstWhere('title', 'Introduction to Web Development');
        $dataScience = $courses->firstWhere('title', 'Data Science Fundamentals');
        $business = $courses->firstWhere('title', 'Business Management Essentials');

        $materials = [
            [
                'title' => 'HTML & CSS Quick Reference Guide',
                'description' => 'A comprehensive reference guide covering all HTML elements and CSS properties with practical examples.',
                'type' => 'pdf',
                'file_path' => '#',
                'course_id' => $webDev?->id,
                'author' => 'Mozilla Developer Network',
                'is_active' => true,
            ],
            [
                'title' => 'JavaScript: The Good Parts - Summary',
                'description' => 'Key concepts and best practices from the classic JavaScript book, condensed for quick learning.',
                'type' => 'document',
                'file_path' => '#',
                'course_id' => $webDev?->id,
                'author' => 'Douglas Crockford',
                'is_active' => true,
            ],
            [
                'title' => 'Building Responsive Layouts with Flexbox',
                'description' => 'Video tutorial series on mastering CSS Flexbox for creating responsive web layouts.',
                'type' => 'video',
                'file_path' => '#',
                'course_id' => $webDev?->id,
                'author' => 'CSS Tricks',
                'is_active' => true,
            ],
            [
                'title' => 'Python Data Analysis Cookbook',
                'description' => 'Practical recipes for data cleaning, transformation, and analysis using Pandas and NumPy.',
                'type' => 'pdf',
                'file_path' => '#',
                'course_id' => $dataScience?->id,
                'author' => 'Jake VanderPlas',
                'is_active' => true,
            ],
            [
                'title' => 'Machine Learning for Beginners',
                'description' => 'An introductory guide to machine learning concepts, algorithms, and practical implementations.',
                'type' => 'document',
                'file_path' => '#',
                'course_id' => $dataScience?->id,
                'author' => 'Andrew Ng',
                'is_active' => true,
            ],
            [
                'title' => 'Free Public Datasets for Practice',
                'description' => 'Curated list of free public datasets to practice your data science and analysis skills.',
                'type' => 'link',
                'file_path' => 'https://www.kaggle.com/datasets',
                'course_id' => $dataScience?->id,
                'author' => 'Kaggle',
                'is_active' => true,
            ],
            [
                'title' => 'Business Model Canvas Template',
                'description' => 'A fillable PDF template for creating and analyzing business models using the Canvas methodology.',
                'type' => 'pdf',
                'file_path' => '#',
                'course_id' => $business?->id,
                'author' => 'Strategyzer',
                'is_active' => true,
            ],
            [
                'title' => 'Effective Leadership Communication',
                'description' => 'Research-backed strategies for improving leadership communication and team management.',
                'type' => 'document',
                'file_path' => '#',
                'course_id' => $business?->id,
                'author' => 'Harvard Business Review',
                'is_active' => true,
            ],
            [
                'title' => 'Study Skills & Time Management',
                'description' => 'Practical techniques for effective studying, note-taking, and managing your learning schedule.',
                'type' => 'pdf',
                'file_path' => '#',
                'course_id' => null,
                'author' => 'Learning Center',
                'is_active' => true,
            ],
            [
                'title' => 'Career Development Resources',
                'description' => 'Links to resume templates, interview preparation guides, and job search strategies.',
                'type' => 'link',
                'file_path' => 'https://www.linkedin.com/learning',
                'course_id' => null,
                'author' => 'LinkedIn Learning',
                'is_active' => true,
            ],
        ];

        foreach ($materials as $material) {
            \App\Models\Material::create($material);
        }

        $this->command->info('Seeded ' . count($materials) . ' learning materials.');
    }

    private function seedWebDevelopmentCourse(): void
    {

        $course = Course::create([
            'title' => 'Introduction to Web Development',
            'description' => 'Learn the fundamentals of web development including HTML, CSS, and JavaScript. Build your first responsive website from scratch.',
            'total_lessons' => 5, // Will be updated by lessons
        ]);

        $lessons = [
            [
                'title' => 'What is Web Development?',
                'order' => 1,
                'content' => "Welcome to Introduction to Web Development!\n\nIn this lesson, we'll explore what web development is all about.\n\nWhat is Web Development?\nWeb development is the process of building websites and web applications that run on the internet. It involves everything from simple static pages to complex dynamic applications.\n\nThe Three Pillars:\n1. HTML (Structure) - The backbone of any web page\n2. CSS (Style) - Makes things look beautiful\n3. JavaScript (Behavior) - Adds interactivity\n\nTypes of Web Developers:\n- Frontend Developer: Works with what users see\n- Backend Developer: Works with servers and databases\n- Full Stack Developer: Does both!\n\nKey Takeaway:\nBy the end of this course, you'll be able to build your own responsive website from scratch using these technologies.",
            ],
            [
                'title' => 'HTML Fundamentals: Building Structure',
                'order' => 2,
                'content' => "HTML (HyperText Markup Language) is the standard language for creating web pages.\n\nBasic HTML Document Structure:\n\n<!DOCTYPE html>\n<html>\n<head>\n    <title>My First Page</title>\n</head>\n<body>\n    <h1>Hello, World!</h1>\n    <p>This is my first paragraph.</p>\n</body>\n</html>\n\nCommon HTML Elements:\n- <h1> to <h6>: Headings\n- <p>: Paragraphs\n- <a>: Links\n- <img>: Images\n- <ul>/<ol>: Lists\n- <div>: Division/Container\n- <span>: Inline container\n\nPractice Exercise:\nCreate a simple HTML page with your name as the title, a main heading with your favorite hobby, and a paragraph explaining why you enjoy it.",
            ],
            [
                'title' => 'CSS Styling: Making It Beautiful',
                'order' => 3,
                'content' => "CSS (Cascading Style Sheets) is used to style and layout web pages.\n\nThree Ways to Add CSS:\n1. Inline: style=\"property: value;\"\n2. Internal: <style> tag in head\n3. External: .css file (best practice)\n\nCSS Syntax:\nselector {\n    property: value;\n}\n\nExample:\nbody {\n    font-family: Arial, sans-serif;\n    background-color: #f0f0f0;\n    margin: 0;\n    padding: 20px;\n}\n\nh1 {\n    color: #333;\n    text-align: center;\n}\n\n.box {\n    background: white;\n    border: 1px solid #ddd;\n    padding: 20px;\n    border-radius: 8px;\n}\n\nKey CSS Properties:\n- color, background-color\n- font-size, font-family\n- margin, padding\n- border, border-radius\n- display, flex\n- width, height\n\nPractice: Style your HTML page with a centered layout, nice colors, and rounded corners.",
            ],
            [
                'title' => 'JavaScript: Adding Interactivity',
                'order' => 4,
                'content' => "JavaScript brings your web pages to life with interactivity.\n\nWhere to Write JavaScript:\n- Inline: onclick=\"alert('Hello')\"\n- Internal: <script> tag\n- External: .js file\n\nBasic JavaScript Concepts:\n\nVariables:\nlet name = 'Alice';\nconst age = 25;\nvar oldWay = 'avoid this';\n\nFunctions:\nfunction greet(name) {\n    return 'Hello, ' + name + '!';\n}\n\nEvent Handling:\ndocument.getElementById('myButton')\n    .addEventListener('click', function() {\n        alert('Button clicked!');\n    });\n\nDOM Manipulation:\ndocument.querySelector('.box').style.color = 'blue';\n\nPractice:\nAdd a button to your HTML page. When clicked, it should change the background color of the page and display a greeting message.",
            ],
            [
                'title' => 'Building Your First Responsive Website',
                'order' => 5,
                'content' => "Congratulations! You've learned HTML, CSS, and JavaScript. Now let's put it all together.\n\nWhat is Responsive Design?\nResponsive design ensures your website looks good on all devices - desktops, tablets, and phones.\n\nKey Concepts:\n1. Viewport Meta Tag\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n\n2. Media Queries\n@media (max-width: 768px) {\n    body { font-size: 14px; }\n}\n\n3. Flexible Layouts\n- Use percentages instead of fixed pixels\n- Use CSS Grid or Flexbox\n\nProject: Personal Portfolio Page\nCreate a one-page portfolio that includes:\n- A header with your name and navigation\n- An about section with your bio\n- A projects section with cards\n- A contact form with validation\n- Responsive design that works on mobile\n\nSteps:\n1. Write the HTML structure\n2. Style with CSS\n3. Add JavaScript for form validation\n4. Make it responsive with media queries\n\nThis project will be your first portfolio piece to show potential employers!",
            ],
        ];

        foreach ($lessons as $lesson) {
            $course->lessons()->create($lesson);
        }
    }

    private function seedDataScienceCourse(): void
    {
        $course = Course::create([
            'title' => 'Data Science Fundamentals',
            'description' => 'Explore the world of data science with Python. Learn data analysis, visualization, and machine learning basics.',
            'total_lessons' => 5,
        ]);

        $lessons = [
            [
                'title' => 'Introduction to Data Science',
                'order' => 1,
                'content' => "Welcome to Data Science Fundamentals!\n\nData science combines statistics, programming, and domain knowledge to extract insights from data.\n\nThe Data Science Process:\n1. Ask Questions\n2. Collect Data\n3. Clean Data\n4. Analyze Data\n5. Visualize Results\n6. Make Decisions\n\nTools of the Trade:\n- Python: Most popular language for data science\n- Pandas: Data manipulation library\n- NumPy: Numerical computing\n- Matplotlib: Data visualization\n- Jupyter Notebooks: Interactive development\n\nReal-World Applications:\n- Predicting customer behavior\n- Medical diagnosis\n- Recommendation systems (Netflix, YouTube)\n- Financial forecasting\n\nWhy Python?\n- Easy to learn\n- Huge ecosystem of libraries\n- Strong community support\n- Free and open source",
            ],
            [
                'title' => 'Python for Data Analysis',
                'order' => 2,
                'content' => "Python is the most popular language for data science. Let's learn the basics.\n\nData Types:\n# Numbers\nage = 25\nprice = 19.99\n\n# Strings\nname = 'Alice'\n\n# Lists\nnumbers = [1, 2, 3, 4, 5]\n\n# Dictionaries\nperson = {'name': 'Alice', 'age': 25}\n\nControl Flow:\nif score >= 80:\n    print('Pass')\nelse:\n    print('Try again')\n\nfor i in range(10):\n    print(i)\n\nFunctions:\ndef calculate_average(numbers):\n    return sum(numbers) / len(numbers)\n\nUsing Pandas:\nimport pandas as pd\n\ndata = pd.read_csv('data.csv')\nprint(data.head())\nprint(data.describe())\n\nPractice:\nWrite a Python script that reads a CSV file, calculates basic statistics (mean, median, standard deviation), and prints the results.",
            ],
            [
                'title' => 'Data Visualization with Matplotlib',
                'order' => 3,
                'content' => "Visualizing data helps us understand patterns and communicate insights effectively.\n\nTypes of Charts:\n- Line charts: Trends over time\n- Bar charts: Comparing categories\n- Pie charts: Parts of a whole\n- Scatter plots: Relationships between variables\n- Histograms: Distribution of data\n\nCreating a Line Chart:\nimport matplotlib.pyplot as plt\n\nmonths = ['Jan', 'Feb', 'Mar', 'Apr']\nsales = [100, 120, 90, 150]\n\nplt.plot(months, sales, marker='o')\nplt.title('Monthly Sales')\nplt.xlabel('Month')\nplt.ylabel('Sales ($)')\nplt.grid(True)\nplt.show()\n\nCreating a Bar Chart:\ncategories = ['A', 'B', 'C', 'D']\nvalues = [23, 45, 56, 78]\n\nplt.bar(categories, values, color='blue')\nplt.title('Category Comparison')\nplt.show()\n\nBest Practices:\n- Choose the right chart type\n- Use clear labels and titles\n- Use color effectively\n- Keep it simple\n- Include source data references",
            ],
            [
                'title' => 'Introduction to Machine Learning',
                'order' => 4,
                'content' => "Machine Learning is a subset of AI that enables computers to learn from data without being explicitly programmed.\n\nTypes of Machine Learning:\n1. Supervised Learning: Learn from labeled data\n   - Regression: Predict continuous values\n   - Classification: Predict categories\n\n2. Unsupervised Learning: Find patterns in unlabeled data\n   - Clustering: Group similar items\n   - Dimensionality Reduction: Simplify data\n\n3. Reinforcement Learning: Learn through trial and error\n\nSimple Linear Regression:\nfrom sklearn.linear_model import LinearRegression\n\nmodel = LinearRegression()\nmodel.fit(X_train, y_train)\npredictions = model.predict(X_test)\n\nKey Terminology:\n- Features: Input variables\n- Labels: Output we want to predict\n- Training: Teaching the model\n- Testing: Evaluating performance\n- Overfitting: Memorizing instead of learning\n- Underfitting: Not learning enough\n\nPractice:\nUse the Iris dataset (built into sklearn) to build a classifier that predicts flower species based on sepal and petal measurements.",
            ],
            [
                'title' => 'Data Science Project: Analysis & Prediction',
                'order' => 5,
                'content' => "Let's put everything together with a complete data science project.\n\nProject: Analyze Student Performance\n\nDataset: Student exam scores and study habits\n\nSteps:\n1. Load and explore the data\n2. Clean missing values\n3. Create visualizations\n4. Build a prediction model\n5. Present findings\n\nExploratory Data Analysis:\nimport pandas as pd\nimport matplotlib.pyplot as plt\n\ndf = pd.read_csv('student_data.csv')\nprint(df.info())\nprint(df.describe())\n\n# Correlation matrix\nprint(df.corr())\n\n# Visualize distributions\ndf['score'].hist(bins=20)\nplt.title('Score Distribution')\nplt.show()\n\nBuilding the Model:\nfrom sklearn.model_selection import train_test_split\nfrom sklearn.ensemble import RandomForestRegressor\n\nX = df[['study_hours', 'attendance', 'previous_score']]\ny = df['final_score']\n\nX_train, X_test, y_train, y_test = train_test_split(\n    X, y, test_size=0.2, random_state=42\n)\n\nmodel = RandomForestRegressor()\nmodel.fit(X_train, y_train)\naccuracy = model.score(X_test, y_test)\nprint(f'Model Accuracy: {accuracy:.2%}')\n\nDeliverable:\nCreate a Jupyter notebook with your complete analysis, including visualizations and a written summary of your findings.",
            ],
        ];

        foreach ($lessons as $lesson) {
            $course->lessons()->create($lesson);
        }
    }

    private function seedBusinessManagementCourse(): void
    {
        $course = Course::create([
            'title' => 'Business Management Essentials',
            'description' => 'Master the core principles of business management including leadership, strategy, and organizational behavior.',
            'total_lessons' => 4,
        ]);

        $lessons = [
            [
                'title' => 'Fundamentals of Management',
                'order' => 1,
                'content' => "Welcome to Business Management Essentials!\n\nManagement is the process of coordinating resources to achieve organizational goals effectively and efficiently.\n\nThe Four Functions of Management:\n1. Planning: Setting goals and strategies\n2. Organizing: Arranging resources\n3. Leading: Motivating people\n4. Controlling: Monitoring progress\n\nManagement Levels:\n- Top Management (CEO, Directors)\n- Middle Management (Department Heads)\n- First-Line Management (Supervisors)\n- Team Leaders\n\nKey Management Skills:\n- Technical skills: Job-specific knowledge\n- Human skills: Working with people\n- Conceptual skills: Big-picture thinking\n\nManagement Theories:\n- Scientific Management (Taylor)\n- Administrative Management (Fayol)\n- Bureaucratic Management (Weber)\n- Human Relations Movement (Mayo)\n\nCase Study:\nConsider a local business in Kicukiro District. How would you apply these management principles to improve its operations?",
            ],
            [
                'title' => 'Strategic Planning & Goals',
                'order' => 2,
                'content' => "Strategic planning is the process of defining an organization's direction and making decisions on allocating resources.\n\nThe Strategic Planning Process:\n1. Define mission and vision\n2. Conduct SWOT analysis\n3. Set strategic goals\n4. Develop action plans\n5. Implement and monitor\n\nSWOT Analysis:\n- Strengths: Internal advantages\n- Weaknesses: Internal limitations\n- Opportunities: External possibilities\n- Threats: External risks\n\nSMART Goals:\nS - Specific: Clear and well-defined\nM - Measurable: Quantifiable progress\nA - Achievable: Realistic to accomplish\nR - Relevant: Aligned with mission\nT - Time-bound: Clear deadline\n\nExample:\n\"Increase student enrollment by 20% within the next 6 months by launching an online advertising campaign and partnering with 5 local schools.\"\n\nStrategy Formulation:\n- Cost Leadership: Be the lowest cost provider\n- Differentiation: Offer unique value\n- Focus: Target a specific market segment\n\nExercise:\nCreate a strategic plan for a small business in your community. Include a SWOT analysis and three SMART goals.",
            ],
            [
                'title' => 'Leadership & Team Management',
                'order' => 3,
                'content' => "Leadership is the ability to influence and guide others toward achieving common goals.\n\nLeadership Styles:\n1. Autocratic: Leader makes all decisions\n2. Democratic: Team participates in decisions\n3. Laissez-Faire: Team has freedom\n4. Transformational: Inspires change\n5. Servant Leadership: Focuses on serving others\n\nBuilding Effective Teams:\n- Clear goals and roles\n- Open communication\n- Trust and respect\n- Diversity of skills\n- Accountable members\n\nTuckman's Team Development Stages:\n1. Forming: Getting to know each other\n2. Storming: Conflict and disagreement\n3. Norming: Establishing norms\n4. Performing: Working effectively\n5. Adjourning: Wrapping up\n\nMotivation Theories:\n- Maslow's Hierarchy of Needs\n- Herzberg's Two-Factor Theory\n- Expectancy Theory\n\nCommunication Skills:\n- Active listening\n- Clear messaging\n- Empathy\n- Feedback giving and receiving\n\nActivity:\nThink of a leader you admire. What leadership style do they use? What makes them effective? Share your thoughts.",
            ],
            [
                'title' => 'Business Operations & Entrepreneurship',
                'order' => 4,
                'content' => "Operations management focuses on efficiently converting inputs into outputs.\n\nKey Operations Areas:\n- Product/Service Design\n- Quality Management\n- Supply Chain Management\n- Inventory Management\n- Process Improvement\n\nQuality Management:\n- Total Quality Management (TQM)\n- Six Sigma\n- Continuous Improvement (Kaizen)\n- Quality Circles\n\nStarting a Business in Rwanda:\n1. Business Idea & Market Research\n2. Business Plan Development\n3. Registration (RDB)\n4. Licensing and Permits\n5. Finding Capital\n6. Launch and Operations\n\nFinancial Management Basics:\n- Revenue and costs\n- Profit and loss statements\n- Cash flow management\n- Break-even analysis\n- Budgeting\n\nEntrepreneurship Opportunities in Kicukiro:\n- Online education services\n- Agri-business\n- Technology solutions\n- Tourism and hospitality\n- Retail and e-commerce\n\nFinal Project:\nDevelop a one-page business plan for a venture that could succeed in Kicukiro District. Include:\n- Problem statement\n- Solution\n- Target market\n- Revenue model\n- Key resources needed\n\nCongratulations on completing this course! You now have a solid foundation in business management.",
            ],
        ];

        foreach ($lessons as $lesson) {
            $course->lessons()->create($lesson);
        }
    }

    private function seedEnglishCommunicationCourse(): void
    {
        $course = Course::create([
            'title' => 'English for Professional Communication',
            'description' => 'Improve your professional English communication skills for the workplace. Covers writing, speaking, and presentations.',
            'total_lessons' => 4,
        ]);

        $lessons = [
            [
                'title' => 'Professional Writing Fundamentals',
                'order' => 1,
                'content' => "Welcome to English for Professional Communication!\n\nProfessional writing is clear, concise, and purposeful.\n\nPrinciples of Professional Writing:\n1. Know your audience\n2. State your purpose clearly\n3. Be concise\n4. Use professional tone\n5. Proofread carefully\n\nEmail Etiquette:\nSubject Line: Clear and descriptive\nSalutation: Dear Mr./Ms. [Name],\nBody: State purpose → Provide details → Call to action\nClosing: Sincerely, Best regards, Thank you\n\nExample - Good Email:\nSubject: Meeting Request: Course Curriculum Review\n\nDear Mr. Habimana,\n\nI would like to schedule a meeting to review the updated course curriculum for next semester. \n\nWould you be available on Thursday at 2:00 PM? Please let me know if this works for you.\n\nBest regards,\nAlice Mugabo\n\nCommon Mistakes to Avoid:\n- Using informal language (gonna, wanna)\n- ALL CAPS (shouting)\n- Forgetting attachments\n- Vague subject lines\n- Typos and grammatical errors\n\nPractice:\nWrite a professional email requesting information about a training program. Include a clear subject line, professional greeting, and specific questions.",
            ],
            [
                'title' => 'Business Vocabulary & Expressions',
                'order' => 2,
                'content' => "Building a strong business vocabulary enhances your professional communication.\n\nEssential Business Expressions:\n\nMeetings:\n- \"Let's touch base\"\n- \"Circle back to that\"\n- \"Put a pin in it\"\n- \"On the same page\"\n\nNegotiations:\n- \"Win-win situation\"\n- \"Bottom line\"\n- \"Think outside the box\"\n- \"Best alternative to a negotiated agreement\"\n\nReporting:\n- \"In a nutshell\"\n- \"The bottom line is\"\n- \"Moving forward\"\n- \"Key takeaways\"\n\nProfessional Vocabulary:\n\nInstead of...             Use...\nHelp                      Assist, Support\nShow                      Demonstrate\nGive                      Provide, Submit\nGet                       Obtain, Receive\nUse                       Utilize\n\nFormal vs. Informal:\nInformal: \"Can you look into this?\"\nFormal: \"Could you please investigate this matter?\"\n\nIndustry-Specific Terms:\n- Stakeholder: Person with interest\n- Deliverable: Expected output\n- Milestone: Key achievement point\n- KPI: Key Performance Indicator\n- ROI: Return on Investment\n\nExercise:\nRewrite these informal sentences in professional English:\n1. \"Send me the stuff by Friday.\"\n2. \"I don't get what you mean.\"\n3. \"The project is going good.\"\n4. \"Let me know if you need anything else.\"",
            ],
            [
                'title' => 'Public Speaking & Presentations',
                'order' => 3,
                'content' => "Effective presentation skills are crucial for career success.\n\nStructuring a Presentation:\n1. Opening: Hook your audience\n2. Agenda: Preview your points\n3. Body: Present your content\n4. Conclusion: Summarize and call to action\n5. Q&A: Address questions\n\nThe Rule of Three:\nPeople remember three things. Structure your key points in groups of three.\n\nExample Opening:\n\"Good morning everyone. Today, I'll share three ways we can improve our online learning platform: better content, improved engagement, and student support.\"\n\nPresentation Tips:\n- Make eye contact\n- Speak clearly and slowly\n- Use pauses for emphasis\n- Move naturally, don't pace\n- Use slides as visual aids, not scripts\n\nHandling Nerves:\n- Practice thoroughly\n- Breathe deeply\n- Arrive early\n- Focus on the message, not yourself\n- Start with a smile\n\nVisual Aid Best Practices:\n- One idea per slide\n- Use images, not walls of text\n- Consistent formatting\n- Large enough fonts\n- High contrast colors\n\nPractice:\nPrepare a 3-minute presentation on a topic you're passionate about. Record yourself and evaluate your performance using the criteria above.",
            ],
            [
                'title' => 'Cross-Cultural Communication',
                'order' => 4,
                'content' => "In today's global workplace, understanding cultural differences is essential.\n\nWhat is Culture?\nCulture is the shared values, beliefs, and behaviors of a group of people.\n\nKey Cultural Dimensions:\n1. High-Context vs. Low-Context\n   - High-Context (Rwanda, Japan): Implicit communication\n   - Low-Context (US, Germany): Explicit communication\n\n2. Individualism vs. Collectivism\n   - Individualist: Personal achievement\n   - Collectivist: Group harmony (common in Rwanda)\n\n3. Power Distance\n   - High: Respect for hierarchy\n   - Low: Equality emphasized\n\n4. Direct vs. Indirect Communication\n   - Direct: Clear, straightforward\n   - Indirect: Implied, diplomatic\n\nCommunicating Across Cultures:\n- Research cultural norms beforehand\n- Be patient and respectful\n- Avoid assumptions and stereotypes\n- Use clear, simple language\n- Confirm understanding\n\nRespectful Communication:\n- Use titles and formal names unless invited\n- Understand time perceptions\n- Be aware of non-verbal differences\n- Adapt your communication style\n\nRwandan Business Etiquette:\n- Greetings are important\n- Handshake with eye contact\n- Respect for elders and hierarchy\n- Indirect communication is common\n- Relationship before business\n\nFinal Assessment:\nWrite a reflection on how you will apply these cross-cultural communication skills in your professional life. Give specific examples.",
            ],
        ];

        foreach ($lessons as $lesson) {
            $course->lessons()->create($lesson);
        }
    }

    private function seedDigitalMarketingCourse(): void
    {
        $course = Course::create([
            'title' => 'Digital Marketing Fundamentals',
            'description' => 'Learn digital marketing strategies including SEO, social media marketing, and content creation for businesses.',
            'total_lessons' => 4,
        ]);

        $lessons = [
            [
                'title' => 'Introduction to Digital Marketing',
                'order' => 1,
                'content' => "Welcome to Digital Marketing Fundamentals!\n\nDigital marketing uses digital channels to promote products, services, or brands.\n\nKey Digital Marketing Channels:\n1. Search Engine Optimization (SEO)\n2. Social Media Marketing\n3. Email Marketing\n4. Content Marketing\n5. Pay-Per-Click (PPC) Advertising\n6. Affiliate Marketing\n\nThe Digital Marketing Funnel:\nAwareness → Interest → Consideration → Conversion → Loyalty\n\n- Top of Funnel: Blog posts, social media, ads\n- Middle of Funnel: Email, webinars, case studies\n- Bottom of Funnel: Demos, free trials, consultations\n\nWhy Digital Marketing Matters:\n- Global reach\n- Targeted audiences\n- Measurable results\n- Cost-effective\n- Real-time adaptation\n\nSetting SMART Marketing Goals:\n\"Increase website traffic by 30% in 3 months through SEO and social media.\"\n\nDigital Marketing in Rwanda:\n- Mobile-first approach (over 80% of users)\n- WhatsApp is dominant\n- Social media: Facebook, Instagram, Twitter\n- Local platforms: Irembo, YEGO\n\nExercise:\nAnalyze the digital marketing presence of a local Kicukiro business. What channels do they use? What could they improve?",
            ],
            [
                'title' => 'Search Engine Optimization (SEO)',
                'order' => 2,
                'content' => "SEO is the practice of optimizing your website to rank higher in search engine results.\n\nWhy SEO Matters:\n- 75% of users never scroll past the first page\n- Organic traffic is free\n- Builds credibility and trust\n- Long-term results\n\nOn-Page SEO:\n1. Title Tags: Include target keywords\n2. Meta Descriptions: Compelling summaries\n3. Header Tags: H1, H2, H3 structure\n4. URL Structure: Clean, descriptive URLs\n5. Image Alt Text: Describe images\n6. Internal Linking: Link to related pages\n7. Content Quality: Valuable, original content\n\nOff-Page SEO:\n1. Backlinks: Links from other sites\n2. Social signals: Shares and engagement\n3. Guest posting: Write for other blogs\n4. Local SEO: Google My Business\n\nTechnical SEO:\n- Site speed (mobile-friendly)\n- Mobile responsiveness\n- HTTPS security\n- Sitemap.xml\n- Robots.txt\n\nKeyword Research:\n1. Brainstorm relevant topics\n2. Use tools: Google Keyword Planner\n3. Analyze competitors\n4. Focus on long-tail keywords\n\nExample Long-Tail Keywords:\n- \"Best digital marketing course in Kicukiro\"\n- \"How to start an online business in Rwanda\"\n\nLocal SEO for Kicukiro Businesses:\n- Register on Google My Business\n- Get listed in local directories\n- Encourage customer reviews\n- Use location-specific keywords\n\nPractice:\nOptimize a sample webpage for a Kicukiro-based business. Write the title tag, meta description, and suggest 5 keywords.",
            ],
            [
                'title' => 'Social Media Marketing',
                'order' => 3,
                'content' => "Social media marketing uses social platforms to connect with your audience and grow your business.\n\nMajor Platforms:\n- Facebook: Broad audience, ads, groups\n- Instagram: Visual content, stories, influencers\n- LinkedIn: B2B, professional networking\n- Twitter: News, customer service\n- WhatsApp: Direct communication, broadcasts\n- TikTok: Short-form video, younger audience\n\nContent Strategy:\nThe 80/20 Rule:\n- 80% Valuable content (educational, entertaining)\n- 20% Promotional content (products, offers)\n\nContent Types:\n- Educational: Tutorials, tips, guides\n- Behind-the-Scenes: Company culture\n- User-Generated: Customer photos/reviews\n- Interactive: Polls, quizzes, Q&A\n- Stories: Day-to-day updates\n\nBest Practices:\n- Post consistently (3-5x per week)\n- Use high-quality visuals\n- Engage with comments and messages\n- Use relevant hashtags\n- Track analytics\n\nSocial Media Advertising:\n- Facebook/Instagram Ads\n- Audience targeting (location, age, interests)\n- Budget from $5/day\n- Track ROI with pixel\n\nCase Study:\nA small restaurant in Kicukiro uses Instagram to post daily specials and behind-the-scenes cooking videos. They grew their customer base by 40% in 3 months.\n\nActivity:\nCreate a one-week social media content calendar for a business of your choice. Include post types, captions, and hashtags.",
            ],
            [
                'title' => 'Content Marketing & Email Marketing',
                'order' => 4,
                'content' => "Content marketing focuses on creating and distributing valuable content to attract and retain customers.\n\nContent Formats:\n- Blog posts\n- Videos\n- Infographics\n- Podcasts\n- E-books\n- Case studies\n- Webinars\n\nBuilding a Content Strategy:\n1. Define your audience\n2. Set content goals\n3. Choose content types\n4. Create a content calendar\n5. Distribute and promote\n6. Measure results\n\nEmail Marketing Essentials:\nBuilding an Email List:\n- Website sign-up forms\n- Lead magnets (free resources)\n- Events and webinars\n- Social media promotions\n\nEmail Campaign Types:\n- Welcome series\n- Newsletter\n- Promotional offers\n- Abandoned cart reminders\n- Re-engagement campaigns\n\nEmail Best Practices:\n- Compelling subject lines\n- Personalization\n- Mobile-optimized design\n- Clear call-to-action\n- A/B test subject lines\n\nEmail Marketing Tools:\n- Mailchimp (free for beginners)\n- SendGrid\n- Constant Contact\n\nAnalytics & KPIs:\n- Open rate: 20-30% average\n- Click-through rate: 2-5%\n- Conversion rate: 1-3%\n- Unsubscribe rate: < 0.5%\n\nFinal Project:\nCreate a complete digital marketing plan for a local Kicukiro business including:\n1. Business overview and goals\n2. Target audience analysis\n3. SEO strategy\n4. Social media plan\n5. Content marketing approach\n6. Email marketing campaign\n7. Budget and timeline\n8. KPIs and measurement method\n\nCongratulations on completing the Digital Marketing course!",
            ],
        ];

        foreach ($lessons as $lesson) {
            $course->lessons()->create($lesson);
        }
    }
}
