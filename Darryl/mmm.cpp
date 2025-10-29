#include <iostream>
#include <string>
#include <vector>
#include <sstream>
#include <cctype>

using namespace std;

vector<char> tokenize_letters(const string& sentence) {
    vector<char> tokens;
    for (char c : sentence) {
        if (isalpha(c)) {
            tokens.push_back(c); 
        }
    }
    return tokens;
}


string lemmatize_word(const string& word) {
    string lemma = word;
    for (char& c : lemma) {
        c = tolower(c);
    }
    return lemma;
}

int main() {
    
    string inputSentence;
    cout << "Enter a sentence :  ";
    getline(cin, inputSentence);

    
    vector<char> letterTokens = tokenize_letters(inputSentence);
    cout << "Tokenized (letter by letter): ";
    for (char token : letterTokens) {
        cout << token << " ";
    }
    cout << endl;

    stringstream ss(inputSentence);
    string word;
    cout << "Lemmatized (word by word): ";
    int wordCount = 0;
    string combinedCleanWords; 
    while (ss >> word) {
        string cleanWord = "";
        for (char c : word) {
            if (isalpha(c)) {
                cleanWord += c;
            }
        }
        if (!cleanWord.empty()) {
            string lemma = lemmatize_word(cleanWord);
            cout << lemma << " ";
            wordCount++;
			combinedCleanWords += cleanWord; 
        }
    }
    cout << endl;

  
    int letterCount = combinedCleanWords.length();

    
    
    cout << " Count Letters: " << letterCount << endl;
    cout << "Words: " << wordCount << endl;

    return 0;
}