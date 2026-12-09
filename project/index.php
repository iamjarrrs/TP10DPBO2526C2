<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/AuthorModel.php';
require_once __DIR__ . '/Models/CategoryModel.php';
require_once __DIR__ . '/Models/BookModel.php';
require_once __DIR__ . '/Models/MemberModel.php';
require_once __DIR__ . '/Models/LoanModel.php';
require_once __DIR__ . '/ViewModels/AuthorViewModel.php';
require_once __DIR__ . '/ViewModels/CategoryViewModel.php';
require_once __DIR__ . '/ViewModels/BookViewModel.php';
require_once __DIR__ . '/ViewModels/MemberViewModel.php';
require_once __DIR__ . '/ViewModels/LoanViewModel.php';

$entity = $_GET['entity'] ?? 'books';
$action = $_GET['action'] ?? 'list';

if ($entity === 'authors') {
    $model = new AuthorModel($pdo);
    $vm = new AuthorViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/author_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/author_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/author_form.html', $id);
            break;
        case 'save':
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $bio = trim((string) ($_POST['bio'] ?? ''));
            $vm->addAuthor($name, $email, $bio);
            header('Location: index.php?entity=authors&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $bio = trim((string) ($_POST['bio'] ?? ''));
            $vm->updateAuthor($id, $name, $email, $bio);
            header('Location: index.php?entity=authors&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteAuthor($id);
            header('Location: index.php?entity=authors&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'categories') {
    $model = new CategoryModel($pdo);
    $vm = new CategoryViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/category_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/category_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/category_form.html', $id);
            break;
        case 'save':
            $name = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $vm->addCategory($name, $description);
            header('Location: index.php?entity=categories&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $vm->updateCategory($id, $name, $description);
            header('Location: index.php?entity=categories&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteCategory($id);
            header('Location: index.php?entity=categories&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'members') {
    $model = new MemberModel($pdo);
    $vm = new MemberViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/member_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/member_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/member_form.html', $id);
            break;
        case 'save':
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $joinedOn = trim((string) ($_POST['joined_on'] ?? ''));
            $vm->addMember($name, $email, $phone, $joinedOn);
            header('Location: index.php?entity=members&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $joinedOn = trim((string) ($_POST['joined_on'] ?? ''));
            $vm->updateMember($id, $name, $email, $phone, $joinedOn);
            header('Location: index.php?entity=members&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteMember($id);
            header('Location: index.php?entity=members&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} elseif ($entity === 'loans') {
    $loanModel = new LoanModel($pdo);
    $memberModel = new MemberModel($pdo);
    $bookModel = new BookModel($pdo);
    $vm = new LoanViewModel($loanModel, $memberModel, $bookModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/loan_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/loan_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/loan_form.html', $id);
            break;
        case 'save':
            $memberId = (int) ($_POST['member_id'] ?? 0);
            $bookId = (int) ($_POST['book_id'] ?? 0);
            $borrowedOn = trim((string) ($_POST['borrowed_on'] ?? ''));
            $dueOn = trim((string) ($_POST['due_on'] ?? ''));
            $returnedOn = trim((string) ($_POST['returned_on'] ?? ''));
            $vm->addLoan($memberId, $bookId, $borrowedOn, $dueOn, $returnedOn);
            header('Location: index.php?entity=loans&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $memberId = (int) ($_POST['member_id'] ?? 0);
            $bookId = (int) ($_POST['book_id'] ?? 0);
            $borrowedOn = trim((string) ($_POST['borrowed_on'] ?? ''));
            $dueOn = trim((string) ($_POST['due_on'] ?? ''));
            $returnedOn = trim((string) ($_POST['returned_on'] ?? ''));
            $vm->updateLoan($id, $memberId, $bookId, $borrowedOn, $dueOn, $returnedOn);
            header('Location: index.php?entity=loans&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteLoan($id);
            header('Location: index.php?entity=loans&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} else {
    $bookModel = new BookModel($pdo);
    $authorModel = new AuthorModel($pdo);
    $categoryModel = new CategoryModel($pdo);
    $vm = new BookViewModel($bookModel, $authorModel, $categoryModel);

    switch ($action) {
        case 'list':
            $deleteFailed = ($_GET['status'] ?? '') === 'delete_failed';
            echo $vm->renderList(__DIR__ . '/Views/book_list.html', $deleteFailed);
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/book_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/book_form.html', $id);
            break;
        case 'save':
            $title = trim((string) ($_POST['title'] ?? ''));
            $isbn = trim((string) ($_POST['isbn'] ?? ''));
            $publishedYear = (int) ($_POST['published_year'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);
            $authorId = (int) ($_POST['author_id'] ?? 0);
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $vm->addBook($title, $isbn, $publishedYear, $stock, $authorId, $categoryId);
            header('Location: index.php?entity=books&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $isbn = trim((string) ($_POST['isbn'] ?? ''));
            $publishedYear = (int) ($_POST['published_year'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);
            $authorId = (int) ($_POST['author_id'] ?? 0);
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $vm->updateBook($id, $title, $isbn, $publishedYear, $stock, $authorId, $categoryId);
            header('Location: index.php?entity=books&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $deleted = $vm->deleteBook($id);
            $redirect = 'index.php?entity=books&action=list';
            if (!$deleted) {
                $redirect .= '&status=delete_failed';
            }
            header('Location: ' . $redirect);
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
}
