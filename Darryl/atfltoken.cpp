#include <iostream>
#include <string>
#include <cctype>

using namespace std;

int main(){
	string input = "I LOVE ACLC";
	cout << "INPUT SENTENCE:" << input << endl;
	
	string tokenizedOutput = " ";
	string lemmaOutput = " ";
	int letterCount = 0;
	int wordOutput = 0;
	
	bool word = false;
	
	for(char c: input){
		if(isalpha(c)){
			char upperC = staatic_cast<char>(toupper(static_cast<unsigned char>(c)));
			tokenizedOutput += "";
			letterCount += "";
			
			
			if(!word){
			wordCount++;
			word = true;
			}
		} else if(isspace(c)){
			word = false;
		}
	}
	return 0;
}
			
	
	
	